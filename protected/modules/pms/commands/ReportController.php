<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\pms\models\Task;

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
    public function actionAssignment($company_id = 0)
    {
        self::log(__FUNCTION__ . ' Send Assignment report');

        $minhours = 0;
        $maxhours = 10;

        if ($minhours > $maxhours) {
            $minhours = $maxhours;
        }
        $query = User::find()->alias('u');

        $query->joinWith([
            'profile as p'
        ]);

        $query->joinWith([
            'tasks as t'
        ]);

        $query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW
            ]
        ]);
        $query->orWhere([
            't.id' => null
        ]);

        $query->groupBy('u.id');
        $query->select([
            'u.*',
            'SUM(t.estimated_time) as work_time'
        ]);

        $query->orderBy('work_time ASC');

        if (! empty($minhours)) {
            $query->having('work_time >= ' . (3600 * $minhours));
        } elseif (! empty($maxhours)) {
            $query->having('work_time < ' . (3600 * $maxhours));
        }
        $query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        if (! empty($company_id)) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/assignment.php', [
            'query' => $query
        ]);

        $to = 'pc@toxsltech.com';
        $sub = '[Report]' . " User Assignment ";
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $html
        ], true);
    }
}

