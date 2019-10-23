<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$Link = $user->getResetUrl();
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td style="padding: 20px 40px">
		 <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello <?php echo  Html::encode($user->full_name) ?> ,</h3>
         <p style="text-align: left;">Your login Credentials are </p>
         <p><strong>Email:</strong> <?php echo $user->email;?> </p>
         <p>Follow the link for set your password:</p>
         <p><?= Html::a(Html::encode($Link), $Link) ?></p>
	</td>
</tr>
<?= $this->render ( 'footer.php' );?>


