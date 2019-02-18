<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$Link = 'http://tms.jitalent.com:9090/candidate/upload/' . $model->id;

?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">Dear Candidate
			,</h3></td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
			Thank you so much for applying.  Please update required information :</p>


		<p><?= Html::a('Update Your Project', $Link) ?></p>

	</td>
</tr>

<?= $this->render ( 'footer.php' );?>

