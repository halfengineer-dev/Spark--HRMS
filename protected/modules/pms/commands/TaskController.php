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
        $date = date("Y-m-d", strtotime("-1 day"));

        $users = User::findActive();
        foreach ($users->each() as $user) {
            self::log("Delay Task Report " . $user);
            $query = Task::find()->where([
                'in',
                'state_id',
                [
                    Task::STATE_INPROGRESS,
                    Task::STATE_NEW,
                    Task::STATE_ASSIGNED
                ]
            ])->orderBy('id asc');

            $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/delay-report.php', [
                'query' => $query
            ]);

            $subject = '[Report] Delay Task :' . ' [ ' . $date . ' ]';

            $to_mails = 'hr@toxsltech.com';

            EmailQueue::add([
                'to' => $to_mails,
                'subject' => $subject,
                'html' => $message
            ], true);
        }
    }
}

