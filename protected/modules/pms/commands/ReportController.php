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

        $department = Department::findActive()->andWhere([
            'type_id' => Department::TYPE_TECHNICAL
        ]);
        foreach ($department->each() as $department) {
            self::assignment($department);
        }
        self::assignment();
    }

    /**
     * User To Generate Daily User Assignment Report
     */
    public static function assignment($department = null, $company_id = 0)
    {
        self::log(__FUNCTION__ . ' Send Assignment report ' . $department);

        $projects = Project::find()->where([
            'git_enabled' => false
        ]);
        $users = [];
        $finalUsers = [];

        foreach ($projects->each() as $project) {
            // getting unique team-users of each project
            $users += ArrayHelper::index($project->getTeamListQuery()->all(), 'id');
        }
        foreach ($users as $user) {

            $gitProjects = $user->getPmsProjects()->andWhere([
                't.git_enabled' => true
            ]);
            // if user is in project having git_enabled true then skip the user
            if ($gitProjects->count() != 0) {
                continue;
            }
            array_push($finalUsers, $user->id);
        }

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
            '!=',
            'r.rank_id',
            1
        ]);

        // Except users of Director role (having role id = 1)
        $query->andWhere([
            '!=',
            'u.role_id',
            1
        ]);

        // remove users having git_enabled false projects
        $query->andWhere([
            'not in',
            'u.id',
            $finalUsers
        ]);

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
        $to = 'pc@toxsltech.com';

        if ($department) {
            $to = $department->email;
            $sub .= $department;
        }
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $html
        ]);
    }
}

