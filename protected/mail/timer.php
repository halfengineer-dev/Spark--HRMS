<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

//$Link = $user->getLoginUrl();
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left" style="padding: 20px 40px">
		   <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hi,</h3>
		   <p>Dear <?php echo $model->full_name;?></p>
		<p style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">You are not running your timer. Please start your timer on the task you are working on.</p>
	</td>
</tr>
<?= $this->render ( 'footer.php' );?>
  
  