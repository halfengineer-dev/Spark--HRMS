<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">Hello,</h3></td>
	
</tr>
<tr><td><p>We are sad to inform you that you are no longer the part of project.</p></td></tr>
<tr>

	<td align="left">
		<p>Title-<?= $model->title; ?></p>
		<p>Status-<?= $model->getState(); ?></p>
		<p>Manager-<?= $model->createdBy->full_name; ?></p>

	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  