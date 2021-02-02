<?php
/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<!--body-->
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">
			Dear <span><?php echo $user->full_name;?></span>,

		</h3>
		<p style="text-align: left; margin-bottom: 8px;"></p>
		<p>
			<strong>Title :</strong> <?=  $model->title;;?></p>
		<p>
			<strong>Description :</strong> <?=  $model->description;?></p>
	</td>
</tr>
<!--body end-->
