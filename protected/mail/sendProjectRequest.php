<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<?php echo $this->render ( 'header.php' );?>
<tr>
	<td colspan="3" style="padding: 20px 0 0 0;">
		<p
			style="color: #1d2227; color: #000; line-height: 28px; font-size: 22px; margin: 12px 30px; font-weight: 400; border-bottom: 1px solid #ddd; padding: 0 0 10px 0;">Hi <?php echo  Html::encode($user->full_name) ?></p>
		<p
			style="padding: 0; color: #000; width: 500px; margin: 0 30px; line-height: 22px;">
			New Task is added.</p>

		<p
			style="margin: 0 30px; color: #000; border-bottom: 1px solid #ddd; padding: 0 0 10px 0;">
			<strong>Task :</strong><span style="margin: 12px 0px;"> <?php echo $model->linkify(); ?></span>
		</p>



		<p style=" color: #000; padding: 0 0 10px 0; margin-left:30px;">
			<strong>Description : </strong> <div style="margin-left:30px;"> <?php echo $model->description ?></div>
		</p>
	</td>
</tr>

<tr>

</tr>
<?= $this->render ( 'footer.php' );?>
  