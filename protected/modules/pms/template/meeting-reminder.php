<?php
/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<!--body-->
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">
			Dear <span><?= $user?></span>,

		</h3>
		<p style="text-align: left; margin-bottom: 8px;"></p>
		<p>
			<strong>Title :</strong> <?=  $model->linkify();?></p>
		<p>
			<strong>Description :</strong> <?=  $model->description;?></p>
		<p>
			<strong>Project :</strong> <?=  $model->project->linkify();?></p>
		<p>
			<strong>Room :</strong> <?=  $model->room;?></p>
		<p>
			<strong>Time :</strong> <?=  $model->date;?></p>
	</td>
</tr>
<!--body end-->
