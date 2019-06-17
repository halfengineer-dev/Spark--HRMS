<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$Link = $model->getUrl();
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">Greeting,</h3></td>

</tr>
<tr>
	<td><p>Team Please check your daily status</p></td>
</tr>
<tr>

	<td align="left">For project details, Please click on the URL.</td>
</tr>
<tr>
<td><?= Html::a(Html::encode($Link), $Link) ?></td>
</tr>

<?= $this->render ( 'footer.php' );?>
  