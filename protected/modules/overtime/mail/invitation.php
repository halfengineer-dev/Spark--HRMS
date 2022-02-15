<?php
/* @var $this yii\web\View */

// $Link = $user->getLoginUrl();
?>
<?=$this->render('@app/mail/header.php');?>
<style>
.borderstyle {
	border-top: 1px solid #ececec;
}
</style>
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">Hello <?= $employee->user->full_name?>,</h3>
		<p style="text-align: left;"><?= $msg?>
            </p>
		<p style="text-align: left;">
			<b>Title: </b><?= $model->linkify(null, true);?></p>
			<?php if(!is_null($buttons)){?>
		<p>
			<b>Invitation: </b><?= $buttons;?></p> <?php }?>

	</td>
</tr>



<?=$this->render('@app/mail/footer.php');?>