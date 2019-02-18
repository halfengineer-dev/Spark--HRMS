<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$Link = $user->getLoginUrl();
?>
<?= $this->render ( 'header.php' );?>
<div class="password-reset">
	<p>Hello <?php echo  Html::encode($user->full_name) ?>,</p>
	<p>
	Thank you for registering with <?php echo Yii::$app->name ?>.
	Your login Credentials are
	<br>
	Email: <?php echo $user->email;?>
	<br>
	<?php
echo 'Password: ' . $pass;
?>
	<br>
	
	
	<p>Follow the link :</p>

	<p><?= Html::a(Html::encode($Link), $Link) ?></p>
</div>
<?= $this->render ( 'footer.php' );?>


