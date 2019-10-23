<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$module = Yii::$app->getModule('massemailer');
$Link = $module->emailImportHelper::getExtUrlBase() .'candidate/add-details/' . $model->id;

?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td style="padding: 20px 40px">
		 <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;">Hi <?php echo  Html::encode($model->full_name) ?> ,</h3>
		 <p>
		 	Thank you so much for applying. Please update required information :
		 </p>
		 <p><?= Html::a('Update Details', $Link) ?></p>
	</td>
</tr>
<?= $this->render ( 'footer.php' );?>

