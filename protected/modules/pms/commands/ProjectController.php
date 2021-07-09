<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\models\User;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\Platform;
use app\modules\pms\models\ProjectPlatform;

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

    public function actionInvoice()
    {
        self::log(__FUNCTION__ . ' Updating Projects ');
        $query = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_DEV,
                Project::STATE_MAINTANCE
            ]
        ]);
        foreach ($query->each() as $project) {
            self::log('Project : ' . $project);
            $qInvoices = $project->getInvoices()->orderBy('id');
            self::log($project . '::Project invoices  Found:: ' . $qInvoices->count());
            foreach ($qInvoices->each() as $key => $invoice) {
                if ($key != 0) {
                    $invoice->type_id = Invoice::TYPE_MILESTONE;
                } else {
                    $invoice->type_id = Invoice::TYPE_ADVANCE;
                }
                self::log($invoice . ':: invoice updated ' . $invoice->type);
                $invoice->updateAttributes([
                    'type_id'
                ]);
            }
        }
    }

    public function actionRelease()
    {
        self::log(__FUNCTION__);
        $query = ReleaseSheetItem::find()->where([
            'state_id' => ReleaseSheetItem::STATE_PENDING
        ])->andWhere([
            '<',
            'release_date',
            date('Y-m-d')
        ]);

        self::log('Release Sheet Item: ' . $query->count());

        foreach ($query->each() as $projectRelease) {
            self::log('Project Release: ' . $projectRelease);

            $projectRelease->state_id = ReleaseSheetItem::STATE_NOT_RELEASED;
            $projectRelease->updateHistory('AI approved');
            $projectRelease->save();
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
}

