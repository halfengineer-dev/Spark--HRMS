<?php

namespace app\modules\helpdesk\commands;

use app\models\EmailQueue;
use app\modules\helpdesk\models\Ticket;
use yii\base\Controller;

class TicketController extends Controller
{
    
public function actionCheckTicket()
{
    $tickets = Ticket::find()->where([
        'in',
        'state_id',
        [
            Ticket::STATE_NEW,
            Ticket::STATE_ASSIGNED
        ]
    ]);
    
    $current_time = date('Y-m-d H:i:s');
    $itEmail = \Yii::$app->params['it_email'];
    $hrEmail = \Yii::$app->params['hr_email'];
    
    if (! empty($tickets)) {
        $itTickets = [];
        $hrTickets = [];
        foreach ($tickets->each() as $ticket) {
            
            $create_time = date('Y-m-d H:i:s', strtotime("+1 hour", strtotime($ticket->created_on)));
            
            if($create_time < $current_time && $ticket->helpdesk->title == "IT"){
                $itTickets[] = $ticket;
            }
            if($create_time < $current_time && $ticket->helpdesk->title == "HR"){
                $hrTickets[] = $ticket;
            }
        }
        
        $message = \yii::$app->view->renderFile('@app/modules/helpdesk/template/ticketList.php', [
            'tickets' => $itTickets
        ]);
        $message2 = \yii::$app->view->renderFile('@app/modules/helpdesk/template/ticketList.php', [
            'tickets' => $hrTickets
        ]);
        $sub = '[Tickets] :' . "List of tickets not considered yet.";
        
        EmailQueue::add([
            'to' => $itEmail,
            'subject' => $sub,
            'html' => $message
        ], true);
        
        EmailQueue::add([
            'to' => $hrEmail,
            'subject' => $sub,
            'html' => $message2
        ], true);
        
        
    }
}
}