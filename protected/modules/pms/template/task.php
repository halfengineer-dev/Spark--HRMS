<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>

<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			Dear <?php echo $model->assignTo->full_name;?>,</h3></td>
</tr>

<tr>

	<td align="left">
		<p class="feedback">A Task has been assigned to you.</p></br>
		<p>Project-<?= $model->project->title; ?></p></br>
		<p>Task-<?=  $model->linkify();?></p></br>
		<p>Task-<?=  $model->assignTo->linkify();?></p>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  