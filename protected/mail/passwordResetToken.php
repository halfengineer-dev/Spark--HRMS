<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$resetLink = $user->getResetUrl();
?>
	<?= $this->render ( 'header.php' );?>
<tr>
	<td colspan="2" align="left"
		style="padding: 20px 20px 0 20px; border-top: 1px solid rgb(233, 237, 238);">

		<p>Hello <?php echo Html::encode($user->full_name) ?>,</p>


		<p>Follow the link below to reset your password:</p>

		<p><?= Html::a(Html::encode($resetLink), $resetLink) ?></p>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>




