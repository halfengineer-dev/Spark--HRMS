<?php
/* @var $this yii\web\View */
?>
<style>
.check-package {
	border: 1px solid #1fae66;
	padding: 6px 15px;
	background: #1fae66;
	color: white;
	font-size: 13px;
	font-weight: bold;
	border-radius: 5px;
}

a:hover {
	color: #000;
}
</style>
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">Hello
			<?=$model->employee->full_name ?? ''?>,</h3>
		<p style="text-align: left;">Congratulations,Your review has been
			completed, You can check your salary changes.
		
		<p>
			<a href="<?=$link ?>" class="check-package">Check Your New Package</a>
		</p>

	</td>
</tr>
