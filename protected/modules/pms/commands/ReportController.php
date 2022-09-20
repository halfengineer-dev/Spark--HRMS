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
            self::assignment($department);
        }
    }

    /**
     * User To Generate Daily User Assignment Report
     */
    public static function assignment($department = null, $company_id = 0)
    {
        self::log(__FUNCTION__ . ' Send Assignment report ' . $department);

        $teamQuery = Team::find()->alias('t')
            ->joinWith('project as p')
            ->andWhere([
            'p.git_enabled' => false
        ]);
        $teamQuery->joinWith('user as u');
        $teamQuery->select('u.id');

        $minhours = 0;
        $maxhours = 8;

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
            'COUNT(t.id) as task_count',
            'SUM(t.estimated_time) as work_time'
        ]);

        $query->orderBy('work_time ASC');

        $query->having([
            'task_count' => 0
        ]);
        if (! empty($minhours)) {
            $query->orHaving('`work_time` >= ' . (3600 * $minhours));
        } elseif (! empty($maxhours)) {
            $query->orHaving('`work_time` < ' . (3600 * $maxhours));
        }
        $query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        if (! empty($department)) {
            $query->andWhere([
                'u.type_id' => $department->id
            ]);
        }
        // Except external users (having rank id = 1)
        $query->joinWith('role as r');
        $query->andWhere([
            'not in',
            'r.rank_id',
            [
                1,
                100000
            ]
        ]);

        // remove users having git_enabled false projects
        if (0) {
            $query->andWhere([
                'not in',
                'u.id',
                $teamQuery
            ]);
        }

        if (! empty($company_id)) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($query->count() == 0) {
            return 0;
        }
        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/assignment.php', [
            'query' => $query
        ]);
        $sub = '[Report]' . " User Assignment ";

        if ($department) {

            $sub .= $department;

            EmailQueue::add([
                'to' => $department->email,
                'subject' => $sub,
                'html' => $html
            ]);
        }
        EmailQueue::add([
            'to' => $department && $department->type_id == Department::TYPE_TECHNICAL ? 'pc@toxsltech.com' : 'shiv@toxsltech.com',
            'subject' => $sub,
            'html' => $html
        ]);
    }
}

