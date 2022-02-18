<?php

/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<!--body-->
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">
			Dear <span>
             <?php echo $model->project->client->name;?></span>,
		</h3>
		<p style="text-align: left; margin-bottom: 8px;"></p>
		<p>Kindly find the attachment of Invoice</p>
		<p> Project : <?= $model->project?></p>
		<p>Company : <?=  $model->project->company->legal_name;?></p>
		<p>
			 <?php echo $body; ?></p>

	</td>
</tr>
<!--body end-->
