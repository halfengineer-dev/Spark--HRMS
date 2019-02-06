<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

// $Link = $user->getLoginUrl();
?>
<?= $this->render ( 'header.php' );?>
<style>
<!--
p{
display:inline-block;
}
.para{
display:block !important;
}
-->
</style>
<tr>
	<td colspan="2" align="left"
		style=" padding:20px 20px 0 20px;border-top: 1px solid rgb(233, 237, 238);"><h3
			style="margin:0 0 3px 0;  font-size: 19px;">Hi Team, </h3>
			<h3 style="margin: 0; font-weight: 500; font-size: 14spx; border-bottom: 1px solid #eee; padding: 0 0 10px 0;">A new task has been created.</h3>
		<p class="para" style="font-size: 14px; padding:5px 0; text-align: left; color: #000; border-bottom: 1px solid #eee; margin-top: 6px; margin-bottom: 8px;">
			Project - <?php echo $model->project->title?></p>
		<p  class="para" style="font-size: 14px;padding: 5px 0;  text-align: left; color: #000; margin-bottom: 8px; margin-top: 6px; border-bottom: 1px solid #eee;">	Task - <?php echo $model->linkify($model->title)?></p>
		<p style="font-size: 14px;padding: 5px 0;  text-align: left; color: #000; margin-bottom: 8px; margin-top: 6px; border-bottom: 1px solid #eee; display:inline-block;">	Description - <?php echo " $model->description"?></p>
		<p  class="para" style="font-size: 14px; padding: 5px 0;  text-align: left; color: #000; margin-bottom: 8px; margin-top: 6px; border-bottom: 1px solid #eee;"> Assigned To - <?php echo ($model->assign_to_id != "") ? Html::encode($model->assign->full_name) : "Not Assigned Yet" ?></p>
		</p>
	</td>
</tr>



<?= $this->render ( 'footer.php' );?>