<?php
namespace app\commands;

use yii\base\Exception;
use app\components\TConsoleController;
use app\models\EmailQueue;

class EmailController extends TConsoleController
{

    const MAX_ATTEMPTS = 5;

    /**
     * Sending emails
     *
     * @return boolean
     */
    public function actionSend()
    {
        EmailQueue::log("Sending emails");
        $mails = EmailQueue::find()->where([
            'state_id' => EmailQueue::STATE_PENDING
        ])
            ->limit(500)
            ->orderBy('id asc')
            ->all();

        foreach ($mails as $mail) {
            // VarDumper::dump($mail);
            if ($mail->sendNow() > 0)
                EmailQueue::log("Sent email :" . $mail->id);
            else
                EmailQueue::log("NOT Sent email :" . $mail->id);
        }
        return true;
    }
}

