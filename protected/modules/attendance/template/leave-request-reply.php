<?php

use yii\helpers\Html;
use app\modules\attendance\models\LeaveRequest;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?php $Link = $model->getUrl();?>
<tr>
	<td style="padding:20px 40px">
		 <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;">Dear <?php echo $model->createdBy->linkify();?></h3>
	<?php if ($model->state_id == LeaveRequest::STATE_APPROVED) { ?>
			<p style="text-align: left;">Your leave request on <?php echo $model->start_date; ?> is Approved. </p>
		<?php  }elseif($model->state_id == LeaveRequest::STATE_REJECTED)  { ?>
			<p style="text-align: left;">Your leave request on <?php echo $model->start_date; ?> is Rejected. </p>
		<?php }elseif ($model->state_id == LeaveRequest::STATE_CANCELLED) {?>
			<p style="text-align: left;">Your leave request on <?php echo $model->start_date; ?> is Cancelled. </p>
		<?php } ?>
		<?= Html::a($model->description,$Link) ?>
	</td>
</tr>
  