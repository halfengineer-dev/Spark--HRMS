<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectPlatform;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\ReleaseSheetItem;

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
    public function actionUpdateStatus()
    {
        $this->actionApproveStatus();

        self::log(__FUNCTION__ . ' Updating Project Status');
        $query = ProjectStatus::find()->where([
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->andWhere([
            '<',
            'date',
            date('Y-m-d', strtotime('-2 days'))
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
    public function actionApproveStatus()
    {
        self::log(__FUNCTION__ . ' Approve Project Status');
        $query = ProjectStatus::find()->where([
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->andWhere([
            '>=',
            'date',
            date('Y-m-d', strtotime('-2 days'))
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
                Project::STATE_MAINTANCE
            ]
        ])->orderBy('id DESC');

        self::log('Projects  Found: ' . $query->count());

        foreach ($query->each() as $project) {
            if (! $project->manager->isActive()) {
                $project->manager_id = Project::getCurrentUser();
                $project->save();
            }
            $deleted = $project->deleteZeroHoursMembers();
            self::log($project . '  ==> team deleted : ' . $deleted);
        }
    }

    public function actionReleaseSummary($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log(__FUNCTION__);
        $query = ReleaseSheetItem::find()->where([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_PENDING,
                ReleaseSheetItem::STATE_NOT_RELEASED
            ]
        ])->andWhere([
            'release_date' => $date
        ]);

        self::log('Release Sheet Item: ' . $query->count());

        foreach ($query->each() as $projectRelease) {
            self::log('Project Release: ' . $projectRelease);

            if ($projectRelease->state_id != ReleaseSheetItem::STATE_NOT_RELEASED) {
                $projectRelease->state_id = ReleaseSheetItem::STATE_NOT_RELEASED;
                $projectRelease->updateHistory('AI updated NOT released');
                $projectRelease->save();
            }
        }
        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/release-sheet-report.php', [
            'query' => $query
        ]);
        $managersQuery = User::getUsersByRank(5000);
        $sub = '[Report]' . "Release Summary" . ' [ ' . $date . ' ]';
        foreach ($managersQuery->each() as $manager) {
            EmailQueue::add([
                'to' => $manager->email,
                'subject' => $sub,
                'html' => $html
            ], false);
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
        self::log(__FUNCTION__ . ' Archive Projects dryRun=' . $this->dryRun);
        $query = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ])->andWhere([
            '<=',
            'actual_end_date',
            date('Y-m-d', strtotime('-1 year'))
        ]);

        $totalSize = 0;
        foreach ($query->each() as $project) {
            if ($project->is_archived != 2) {
                $totalSize += $project->archive(! $this->dryRun);
            }
        }
        self::log(':Total Size: ' . \Yii::$app->formatter->asSize($totalSize));
    }
}

