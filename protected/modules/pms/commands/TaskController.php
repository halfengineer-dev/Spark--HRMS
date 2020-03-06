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

    public function actionCorrection()
    {
        $query = Task::find()->where([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_UNDERREVIEW
            ]
        ])->andWhere([
            'is',
            'planned_start_date',
            null
        ]);

        echo $query->count();

        foreach ($query->each() as $task) {
            $task->planned_start_date = $task->start_date;
            $task->planned_end_date = $task->end_date;
            if ($task->save(false)) {
                self::log('Update  Task  Start date ' . $task->id);
            }
        }
    }
}

