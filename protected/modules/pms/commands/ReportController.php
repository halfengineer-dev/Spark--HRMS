<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\models\Department;
use app\modules\attendance\models\Record;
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
    public function actionAssignment($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d H:i:s');
        }
        self::log(__FUNCTION__ . ' Send Assignment report: ' . $date);

        if (! Record::isWorking($date) && ! $this->force) {
            self::log(__FUNCTION__ . ' Non Working day');
            return 0;
        }
        $h = intval(date('G', strtotime($date)));
        if ($h < 9 and $h > 20) {
            self::log(__FUNCTION__ . ' Non Working hours ' . $h);
            return 0;
        }
        $departmentQuery = Department::findActive()->andWhere([
            '!=',
            'id',
            9
        ]);

        // $departmentQuery->andWhere([
        // 'type_id' => Department::TYPE_TECHNICAL
        // ]);
        foreach ($departmentQuery->each() as $department) {
            Team::assignment($department, \Yii::$app->user->company_id, $this->dryRun);
        }
    }

    /**
     * User To Generate Daily User status Report
     */
    public function actionStatus($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 days'));
        }
        self::log(__FUNCTION__ . ' Send Status report: ' . $date);

        if (! Record::isWorking($date) && ! $this->force) {
            self::log(__FUNCTION__ . ' Non Working day');
            return 0;
        }

        $departmentQuery = Department::findActive();

        // $departmentQuery->andWhere([
        // 'type_id' => Department::TYPE_TECHNICAL
        // ]);
        foreach ($departmentQuery->each() as $department) {
            Team::status($date, $department);
        }
    }
}

