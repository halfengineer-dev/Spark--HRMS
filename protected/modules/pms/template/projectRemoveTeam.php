<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td>
			<h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hi,</h3>
	</td>
</tr>
<tr>
	<td style="padding-bottom: 0;padding-top: 0;">
	  <p style="text-align: left; margin-bottom: 8px;">We are sad to inform you that you are no longer the part of project.
       </p>
   </td>
</tr>
<tr>
	<td align="left">
		<p><strong>Title-</strong> <?= $model->title; ?></p>
		<p><strong>Status-</strong> <?= $model->getState(); ?></p>
		<p><strong>Manager-</strong> <?= $model->createdBy->full_name; ?></p>

	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  