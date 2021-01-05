<?php
namespace app\modules\helpdesk\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\helpdesk\models\Permission;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Type;

class TimerController extends TConsoleController
{

    /**
     * Send reminder for delayed tickets
     */
    public function actionReminder()
    {
        self::log(__FUNCTION__ . ' Send Reminder of ticket and permission');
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
        self::log(__FUNCTION__ . 'Send Expire Notification');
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
                'ticketsQuery' => $itPermission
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
                'ticketsQuery' => $hrPermission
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
            '<=',
            'DATE(`created_on`)',
            date('Y-m-d', strtotime('-30 days'))
        ]);

        foreach ($query->each() as $ticket) {
            $ticket->state_id = Ticket::STATE_FIXED;
            $ticket->save(false);
        }
    }

    public function actionTicketCorrection()
    {
        $query = Ticket::find()->where([
            'not in',
            'state_id',
            [
                Ticket::STATE_FIXED
            ]
        ])->andWhere([
            'is',
            'planned_start_date',
            null
        ]);

        echo $query->count();

        foreach ($query->each() as $ticket) {
            $ticket->planned_start_date = $ticket->start_date;
            $ticket->planned_end_date = $ticket->end_date;
            if ($ticket->save(false)) {
                self::log('Update  Task  Start date ' . $ticket->id);
            }
        }
    }

    public function actionPermissionCorrection()
    {
        $query = Permission::find()->where([
            'not in',
            'state_id',
            [
                Permission::STATE_FIXED
            ]
        ])->andWhere([
            'is',
            'planned_start_date',
            null
        ]);

        echo $query->count();

        foreach ($query->each() as $permission) {
            $permission->planned_start_date = $permission->start_date;
            $permission->planned_end_date = $permission->end_date;
            if ($permission->save(false)) {
                self::log('Update  Task  Start date ' . $permission->id);
            }
        }
    }
}