<?php
use yii\helpers\Url;
use app\modules\helpdesk\models\Ticket;
?>
<a
	href="<?=Url::toRoute(['/helpdesk/ticket/pending','Ticket[state_id]' => Ticket::STATE_NEW])?>"> <i class="fa fa-ticket"></i><sup> <span
		class="badge bg-orange notiCount-<?= $id ?>"><?=$count?></span></sup></i>
</a>