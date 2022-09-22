<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\pms\models\Task;
use app\models\Department;
use app\modules\pms\models\Project;
use yii\helpers\ArrayHelper;
use app\modules\pms\models\Team;

class ReportController extends TConsoleController
{

    public $force = false;

    public function options($actionID)
    {
        return [
            'date',
            'force'
        ];
    }

    public function optionAliases()
    {
        return [
            'd' => 'date',
            'f' => 'force'
        ];
    }

    /**
     * User To Generate Daily User Assignment Report
     */
    public function actionAssignment()
    {
        self::log(__FUNCTION__ . ' Send Assignment report');

        $departmentQuery = Department::findActive();

        // $departmentQuery->andWhere([
        // 'type_id' => Department::TYPE_TECHNICAL
        // ]);
        foreach ($departmentQuery->each() as $department) {
            Team::assignment($department);
        }
    }
}

