<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */

// $Link = $user->getLoginUrl();
?>
<?= $this->render ( 'header.php' );?>
<style>
.btn-accept {
	border: 1px solid #5cb85c;
	padding: 6px 20px;
	background: #5cb85c;
	color: #fff;
	text-decoration: none;
	margin-bottom: 16px;
	display: inherit;
	border-radius: 24px;
	width: 80px;
}
<!--
-->
</style>

<tr>
	<td colspan="2" align="left"
		style="padding: 20px 20px 0 20px; border-top: 1px solid rgb(233, 237, 238);"><h3
			style="margin: 0 0 7px 0; font-size: 19px;">Hi Team,</h3>
		<p
			style="font-size: 14px; text-align: left; color: #000; margin-bottom: 8px;"><?php echo $content?></p>
		<?php if(! is_null($model)){?>
		<p
			style="font-size: 14px; text-align: left; color: #000; margin-bottom: 8px;">Title - <?php echo $model->linkify()?></p>
		<?php } ?>
	</td>
</tr>


<?= $this->render ( 'footer.php' );?>