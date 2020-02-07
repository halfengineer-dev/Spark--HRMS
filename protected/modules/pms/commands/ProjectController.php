<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\modules\pms\models\ProjectStatus;

class ProjectController extends TConsoleController
{

    /**
     * Update all employee's project status whose project status are in submitted state and no action is performed on these status
     */
    public function actionUpdateStatus()
    {
        self::log(__FUNCTION__ . ' Updating Project Status');
        $query = ProjectStatus::find()->where([
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->andWhere([
            '<',
            'date',
            date('Y-m-d', strtotime('-7 days'))
        ]);

        self::log('Project Status Found: ' . $query->count());

        foreach ($query->each() as $projectStatus) {
            self::log('Status: ' . $projectStatus->createdBy);
            $projectStatus->state_id = ProjectStatus::STATE_REJECTED;
            $projectStatus->updateHistory('Automatically Rejected after 7 days.');
            $projectStatus->save();
        }
    }

    /**
     * Update all employee's project status whose project status are in submitted state and no action is performed on these status
     */
    public function actionStatusUpdate()
    {
        self::log(__FUNCTION__ . ' Updating Project Status');
        $query = ProjectStatus::find()->where([
            '!=',
            'state_id',
            ProjectStatus::STATE_APPROVED
        ]);

        self::log('Project Status Found: ' . $query->count());

        foreach ($query->each() as $projectStatus) {
            $type = ProjectStatus::TYPE_DEV;
            if (in_array($projectStatus->project->state_id, $projectStatus->getTypeOptions())) {
                $type = $projectStatus->project->state_id;
            }
            self::log('Status: ' . $projectStatus->createdBy);
            $projectStatus->type_id = $type;
            $projectStatus->save();
        }
    }
}

