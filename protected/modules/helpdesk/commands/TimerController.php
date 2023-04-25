<?php
namespace app\modules\helpdesk\commands;

use app\components\TConsoleController;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Type;

class TimerController extends TConsoleController
{

    /**
     * Send reminder for delayed tickets
     */
    public function actionReminder()
    {
        self::log(__FUNCTION__ . ' Send Reminder of ticket');
        $types = Type::findActive()->all();
        foreach ($types as $helpdesk) {

            $helpdesk->remindTickets();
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
}