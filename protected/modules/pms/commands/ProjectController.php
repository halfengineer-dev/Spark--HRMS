<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\models\User;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectPlatform;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\SettingsForm;

class ProjectController extends TConsoleController
{

    /**
     * Project Add user
     *
     * @param integer $id
     * @param integer $user
     */
    public function actionTeamAdd($id, $user)
    {
        $model = Project::findOne($id);
        $user = User::findOne($user);
        if ($user && $user->isActive()) {
            $model->addTeam($user);
        }
    }

    /**
     * Project Add user
     *
     * @param integer $id
     * @param integer $user
     */
    public function actionTeamRemove($id, $user)
    {
        $model = Project::findOne($id);
        $model->removeTeam($user);
    }

    /**
     * Update all employee's project status whose project status are in submitted state and no action is performed on these status
     */
    public function actionUpdateStatus($days = 3)
    {
        // $this->actionApproveStatus($days);
        self::log(__FUNCTION__ . ' Updating Project Status');
        $query = ProjectStatus::find()->where([
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->andWhere([
            '<',
            'date',
            date('Y-m-d', strtotime("-$days days"))
        ]);

        self::log('Project Status Found: ' . $query->count());

        foreach ($query->each() as $projectStatus) {
            self::log('Status: ' . $projectStatus->createdBy);
            $projectStatus->state_id = ProjectStatus::STATE_REJECTED;
            $projectStatus->updateHistory('AI Rejected after 2 days.');
            $projectStatus->save();
        }
    }

    /**
     * Update all employee's project status whose project status are in submitted state and no action is performed on these status
     */
    public function actionApproveStatus($days = 3)
    {
        self::log(__FUNCTION__ . ' Approve Project Status');

        $settings = new SettingsForm();

        self::log(__FUNCTION__ . ' autoApproveStatusIfMerged ==> ' . $settings->autoApproveStatusIfMerged);
        if (! $settings->autoApproveStatusIfMerged) {

            return 0;
        }

        $query = ProjectStatus::find()->where([
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->andWhere([
            '>=',
            'date',
            date('Y-m-d', strtotime("-$days days"))
        ]);

        self::log('Project Status Found: ' . $query->count());

        foreach ($query->each() as $projectStatus) {
            self::log('Project Status: ' . $projectStatus);

            if ($projectStatus->getActiveGitMergesCount() == 0) {
                continue;
            }
            if ($projectStatus->getUnapprovedGitMergesCount() > 0) {
                continue;
            }
            $projectStatus->state_id = ProjectStatus::STATE_APPROVED;
            $projectStatus->updateHistory('AI approved');
            $projectStatus->save();
        }
    }

    /**
     * Auto update team of project.
     *
     * @return number
     */
    public function actionTeam()
    {
        if (! $this->force && date('d') != '01') {
            self::log(__FUNCTION__ . ' Not updating ');
            return 0;
        }

        self::log(__FUNCTION__ . ' Updating Projects ');
        $query = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_DEV,
                Project::STATE_MAINTANCE,
                Project::STATE_HOLD,
                Project::STATE_PLAN
            ]
        ])->orderBy('id DESC');

        self::log('Projects  Found: ' . $query->count());

        foreach ($query->each() as $project) {
            if (! $project->manager->isActive()) {
                $project->manager_id = Project::getCurrentUser();
                $project->save();
            }
            if ($project->state_id == Project::STATE_HOLD) {

                $project->holdProgressTasks();
            } else {
                $deleted = $project->deleteZeroHoursMembers();
                self::log($project . '  ==> team deleted : ' . $deleted);
            }
        }
    }

    public function actionPlatform($id)
    {
        self::log(__FUNCTION__);
        $query = ProjectPlatform::find()->where([
            'project_id' => $id
            // 'state_id' => ProjectPlatform::STATE_ACTIVE
        ]);

        self::log('ProjectPlatform Items: ' . $query->count());

        foreach ($query->each() as $projectPlatform) {
            self::log('ProjectPlatform: ' . $projectPlatform);

            $projectPlatform->gitCreateProject();
        }
    }

    public function actionArchive()
    {
        self::log(' Archive Projects dryRun=' . $this->dryRun);
        $query = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ])->andWhere([
            'is_archived' => 1
        ]);
        foreach ($query->each() as $project) {
            self::log(' Archive Project :' . $project);
            $project->archiveAndClose(true);
        }
    }

    public function actionArchive2()
    {
        self::log(' Archive Projects dryRun=' . $this->dryRun);
        $query = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ])->andWhere([
            'is_archived' => 2
        ]);
        foreach ($query->each() as $project) {
            self::log(' Archive Project :' . $project);
            $project->archiveAndClose(true);
        }
    }

    /**
     * Update all employee's project status whose project status are in submitted state and no action is performed on these status
     */
    public function actionCost()
    {
        self::log(__FUNCTION__ . '  ProjectStatus ');
        $query = ProjectStatus::find()->alias('t')->joinWith('project as p');

        $query->andWhere([
            'in',
            'p.state_id',
            [
                Project::STATE_DEV,
                Project::STATE_MAINTANCE,
                Project::STATE_HOLD,
                Project::STATE_PLAN
            ]
        ])->andWhere([
            'OR',
            [
                't.rate' => null
            ],
            [
                't.rate' => 0
            ]
        ]);
        foreach ($query->each() as $status) {
            self::log($status->id . '  ==>  ' . $status);

            $status->save();
        }
    }

    public function actionAutoLock()
    {
        self::log('Lock Projects dryRun=' . $this->dryRun);
        $query = Project::find()->where([
            'is_lock' => Project::IS_UNLOCK,
            'track_budget' => 1
        ]);
        $query->andWhere([
            'in',
            'state_id',
            [
                Project::STATE_MAINTANCE,
                Project::STATE_DEV
            ]
        ]);

        foreach ($query->each() as $project) {
            self::log(' Lock Project :' . $project);
            $project->is_lock = Project::IS_LOCK;

            $project->updateAttributes([
                'is_lock'
            ]);
        }
    }
}

