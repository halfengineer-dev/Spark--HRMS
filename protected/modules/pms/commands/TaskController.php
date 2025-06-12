<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Task;
use app\modules\pms\models\Project;

class TaskController extends TConsoleController
{

    public function actionCompletetionReport()
    {
        self::log(__FUNCTION__ . ' Sending Completetion Task Report');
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

    /**
     * Optimise Tasks everyday at 6 AM
     */
    public function actionOptimise()
    {
        self::log(__FUNCTION__ . ' Optimise Task ');
        $query = User::findActive()->andWhere([
            '!=',
            'role_id',
            User::ROLE_ADMIN
        ]);
        self::log('Tasks not assigned properly : ' . $query->count());

        foreach ($query->each() as $user) {
            Task::optimiseMyTasksAll($user->id);
        }
    }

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

    public function actionArchive()
    {
        $query = Task::find()->alias('t')->joinWith('project as p');

        $query->where([
            'in',
            't.state_id',
            [
                Task::STATE_CLOSED
            ]
        ]);

        $query->andWhere([
            'in',
            'p.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);

        self::log('Tasks closed : ' . $query->count());
        $query->orderBy('t.id ASC');
        $query->limit($this->limit);
        foreach ($query->each() as $task) {
            $task->archive();
            self::log($task->id . ' :archived  :');
        }
    }
    public function actionFixed()
    {
        $query = Task::find()->alias('t')->joinWith('project as p');
        
        $query->where([
            'in',
            't.state_id',
            [
                Task::STATE_UNDERREVIEW
            ]
        ]);
        
        $query->andWhere([
            'in',
            'p.state_id',
            [
                Project::STATE_MAINTANCE,
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
            ]
        ]);
        
        self::log('Tasks pending : ' . $query->count());
        $query->orderBy('t.id ASC');
        $query->limit($this->limit);
        foreach ($query->each() as $task) {
            $task->state_id = Task::STATE_FIXED;
            $task->updateAttributes(['state_id']);
           // $task->save();
            //$task->archive();
            self::log($task->id . ' :fixed  :');
        }
    }
    public function actionMilestoneTime()
    {
        $query = Milestone::find()->alias('t')->joinWith('project as p');

        $query->where([
            'in',
            't.state_id',
            [
                Task::STATE_INPROGRESS
            ]
        ]);
        self::log('milestones: ' . $query->count());
        foreach ($query->each() as $milestone) {
            $milestone->updateActualTime();
        }
    }

    public function actionMilestone()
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
            't.milestone_id' => null
        ]);

        self::log('Tasks not milestone properly : ' . $query->count());
        foreach ($query->each() as $task) {
            $list = $task->getMilestoneOptions();
            if (! empty($list)) {
                self::log('Task updating: ' . $task);
                $task->milestone_id = array_keys($list)[0];
                $task->updateAttributes([
                    'milestone_id'
                ]);
            } else {
                self::log('Task NOT updating as milestone missing: ' . $task);
            }
        }
    }
}

