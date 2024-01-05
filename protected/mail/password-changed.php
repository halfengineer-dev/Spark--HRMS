<?php

/* @var $this yii\web\View */
?>

<?= $this->render ( 'header.php' );?>
	<tr>
		<td>
			<h2
				style="font-weight: 500; background: #daf2e5; font-size: 28px; color: #44b272; text-align: center; margin: 0; padding: 15px 0;">Password Changed</h2>
		</td>
	</tr>
	<tr>
		<td style="padding: 30px 50px;">
			<h3 style="margin: 0;">Dear <?= $user->full_name;?>,</h3>
			<p style="margin-top: 6px;">
			This is to inform you that your password has been changed successfully.
			</p>

			<hr style="border-top: 1px solid #c0c5d7fa !important; border: 0">
		</td>
	</tr>
  <?= $this->render ( 'footer.php' );?>