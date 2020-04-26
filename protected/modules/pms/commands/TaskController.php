<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\pms\models\Task;

class TaskController extends TConsoleController
{

    public function actionDelayReport()
    {
        self::log(__FUNCTION__ . ' Sending Delay Task Report');
        $date = date("Y-m-d", strtotime("-1 day"));
        $query = User::findActive()->andWhere([
            '!=',
            'role_id',
            USER::ROLE_ADMIN
        ]);

        $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/delay-report.php', [
            'query' => $query,
            'date' => $date
        ]);

        $subject = '[Report]  Delay Task :' . ' [ ' . $date . ' ]';

        $to_mails = 'pc@toxsltech.com';

        EmailQueue::add([
            'to' => $to_mails,
            'subject' => $subject,
            'html' => $message
        ], true);
    }

    public function actionAssignedTo()
    {
        $query = Task::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as u')
            ->joinWith('assignTo as a');

        $query->where([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_HOLD
            ]
        ]);
        $query->andWhere([
            'not in',
            'a.state_id',
            [
                User::STATE_ACTIVE
            ]
        ]);

        self::log('Tasks not assigned properly : ' . $query->count());

        foreach ($query->each() as $task) {
            if (! $task->project->manager->isActive()) {
                $query = $task->project->getTeamListQuery()->joinWith('role as r');
                $query->andWhere([
                    '>=',
                    'r.rank_id',
                    9000
                ]);
                if ($query->count()) {
                    $task->project->manager_id = $query->one()->id;
                } else {
                    $task->project->manager_id = Task::getCurrentUser();
                }
            }
            self::log($task->id . ' :Updating   assignTo   :' . $task->assignTo . ' ==>' . $task->project->manager);
            $task->assign_to_id = $task->project->manager_id;
            $task->state_id = Task::STATE_NEW;
            if ($task->save(false)) {
                $task->project->addTeam($task->assignTo, 0);
            }
        }
    }

    public function actionTeam()
    {
        $query = Task::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as u')
            ->joinWith('assignTo as a');

        $query->where([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_HOLD
            ]
        ]);

        self::log('Tasks team    : ' . $query->count());

        foreach ($query->each() as $task) {
            self::log($task->id . 'Task     project: ' . $task->project);
            $task->project->addTeam($task->assignTo, $task->project->manager_id == $task->assign_to_id ? 0 : 1);
        }
    }
}

