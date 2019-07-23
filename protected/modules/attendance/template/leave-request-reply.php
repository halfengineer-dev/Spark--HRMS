<?php

use yii\helpers\Html;
use app\modules\attendance\models\LeaveRequest;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<?php $Link = $model->getUrl();?>
<tr>
	<td>
		<h4>Dear <?php echo $model->createdBy->linkify();?></h4>
		<?php if ($model->state_id == LeaveRequest::STATE_APPROVED) { ?>
			<p class="feedback">Your leave request on <?php echo $model->start_date; ?> is Approved. </p>
		<?php  }elseif($model->state_id == LeaveRequest::STATE_REJECTED)  { ?>
			<p class="feedback">Your leave request on <?php echo $model->start_date; ?> is Rejected. </p>
		<?php }elseif ($model->state_id == LeaveRequest::STATE_CANCELLED) {?>
			<p class="feedback">Your leave request on <?php echo $model->start_date; ?> is Cancelled. </p>
		<?php } ?>
	</td>
</tr>

<tr>
	<td>
		<?= Html::a($model->description,$Link) ?>
						
	</td>
</tr>

<tr>
	<td>&nbsp;</td>
</tr>
<?= $this->render ( 'footer.php' );?>
  