<?php
namespace app\modules\helpdesk\commands;

use app\components\TConsoleController;
use app\models\EmailQueue;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Type;
use app\components\helpers\TEmailTemplateHelper;
use app\modules\helpdesk\models\Permission;

class TimerController extends TConsoleController
{

    /**
     * Send reminder for delayed tickets
     */
    public function actionReminder()
    {
        self::log( __FUNCTION__. ' Send Reminder of ticket and permission');
        $types = Type::findActive()->all();
        foreach ($types as $helpdesk) {

            $helpdesk->remindTickets();
            $helpdesk->remindPermissions();
        }
    }

    /**
     * clear old tickets automcatilly after 30 days
     */
    public function actionExpirePermissions()
    {
        self::log( __FUNCTION__. 'Send Expire Notification');
        $query = Permission::find()->where([
            'in',
            'state_id',
            [
                Permission::STATE_UNDERREVIEW
            ]
        ]);
        $query->andWhere([
            'DATE(`expired_date`)' => date('Y-m-d', strtotime('+1 days'))
        ]);

        $itPermission = $query->andWhere([
            'helpdesk_id' => 5
        ]);

        if ($itPermission->count() > 0) {

            $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticketList.php', [
                'tickets' => $itPermission
            ]);

            $sub = '[Permission] :' . ' Expiring Soon:' . $query->count();

            EmailQueue::add([
                'to' => \Yii::$app->params['it_email'],
                'subject' => $sub,
                'html' => $message
            ], true);
        }

        $hrPermission = $query->andWhere([
            'helpdesk_id' => 6
        ]);

        if ($hrPermission->count() > 0) {

            $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticketList.php', [
                'tickets' => $hrPermission
            ]);

            $sub = '[Permission] :' . ' Expiring Soon:' . $query->count();

            EmailQueue::add([
                'to' => \Yii::$app->params['hr_email'],
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    /**
     * clear old tickets automcatilly after 30 days
     */
    public function actionExpireTickets()
    {
        $query = Ticket::find()->where([
            'in',
            'state_id',
            [
                Ticket::STATE_UNDERREVIEW
            ]
        ]);
        $query->andWhere([
            'DATE(`created_on`)' => date('Y-m-d', strtotime('-30 days'))
        ]);
        foreach ($query->each() as $ticket) {
            $ticket->state_id = Ticket::STATE_FIXED;
            $ticket->save();
        }
    }
}