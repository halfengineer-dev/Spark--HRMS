<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$resetLink = $user->getVerified();
?>

<!-------------------body start---------------------------->
<tr>
	<td style="padding: 20px 40px">
		<p style="text-align: left;">
			Welcome <?php echo  Html::encode($user->full_name) ?> !!!!</p> 
			<p> You are now part of team. You can login and reset your password.</p>
		<p style="margin: 20px 0px">
			<a href="<?= $resetLink?>"
				style="display: inline-block; padding: 10px 20px; font-size: 17px; color: #fff; background: #1473a0; border-radius: 5px; text-decoration: none">Login</a>
		</p>
		<p>If the above link does not work, click on the below link.</p>
		<p><?= Html::a(Html::encode($resetLink), $resetLink) ?></a>
		</p>
	</td>
	</td>
</tr>
<!-------------------body end---------------------------->



