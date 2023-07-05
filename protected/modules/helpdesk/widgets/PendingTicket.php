<?php
namespace app\modules\helpdesk\widgets;

use app\components\TBaseWidget;
use Yii;
use app\modules\helpdesk\models\Ticket;

class PendingTicket extends TBaseWidget
{

    public $id = "pending-ticket";

    public function renderHtml()
    {
        $count = Ticket::find()->where([
            'in',
            'state_id',
            [
                Ticket::STATE_NEW,
                Ticket::STATE_INPROGRESS,
                Ticket::STATE_ASSIGNED
            ]
        ])
            ->andWhere([
            'assign_to_id' => Yii::$app->user->id
        ])
            ->count();

        echo $this->render('_ticket', [
            'id' => $this->id,
            'count' => $count
        ]);
    }
}