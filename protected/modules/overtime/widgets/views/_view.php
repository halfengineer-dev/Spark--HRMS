<?php
use app\modules\training\models\Attendee;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\overtime\models\Employee;
use yii\helpers\VarDumper;
?>
<div class="card">
	<div class="card-body">
		<h4>Please mark your presence :</h4>
		<?php
		if ($invitation->state_id == Employee::STATE_INVITED || $invitation->state_id == Employee::STATE_REJECTED) {

    echo Html::a('Will Come', Url::toRoute([
        'employee/approval',
        'record_id' => $invitation->record_id,
        'user_id' => $invitation->user_id,
        'approval' => Employee::STATE_CONFIRMED
    ]), [
        'class' => 'btn btn-primary mr-2'
    ]);
}
if ($invitation->state_id == Employee::STATE_INVITED || $invitation->state_id == Employee::STATE_CONFIRMED) {
    echo Html::a('Will Not Come', Url::toRoute([
        'employee/approval',
        'record_id' => $invitation->record_id,
        'user_id' => $invitation->user_id,
        'approval' => Employee::STATE_REJECTED
    ]), [
        'class' => 'btn btn-danger mr-2'
    ]);
}
?>
	</div>
</div>