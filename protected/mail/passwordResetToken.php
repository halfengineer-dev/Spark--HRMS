<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$resetLink = $user->getResetUrl ();
?>

<tr>
	<td style="padding: 20px 40px;">
		 <h3 style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;" class="name">Hello <?php echo  Html::encode($user->full_name) ?>,</h3>
		 <p>Follow the link below to reset your password:</p>
		<p><?= Html::a(Html::encode($resetLink), $resetLink) ?></p>
	</td>
</tr>
