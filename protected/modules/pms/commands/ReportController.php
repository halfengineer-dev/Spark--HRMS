<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\models\Department;
use app\modules\attendance\models\Holiday;
use app\modules\pms\models\Team;
use app\modules\attendance\models\Record;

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

        if (! Record::isWorking() && ! $this->force) {
            self::log(__FUNCTION__ . ' Non Working day');
            return 0;
        }

        $departmentQuery = Department::findActive();

        // $departmentQuery->andWhere([
        // 'type_id' => Department::TYPE_TECHNICAL
        // ]);
        foreach ($departmentQuery->each() as $department) {
            Team::assignment($department);
        }
    }
}

