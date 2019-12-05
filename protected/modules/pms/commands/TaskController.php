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
        self::log( __FUNCTION__. ' Sending Delay Task Report');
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
}

