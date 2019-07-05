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
<div class="password-reset">
	<p>Hello <?php echo  Html::encode($user->full_name) ?>,</p>
	<p>
	Your login Credentials are
	<br>
	Email: <?php echo $user->email;?>
	<br>
	<p>Follow the link for set your password:</p>

	<p><?= Html::a(Html::encode($Link), $Link) ?></p>
</div>
<?= $this->render ( 'footer.php' );?>


