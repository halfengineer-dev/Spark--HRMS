<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

//$Link = $user->getLoginUrl();
?>
<?= $this->render ( 'header.php' );?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;" class="name">Hi <?php echo  Html::encode($user->full_name) ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;">Your
			account has been successfully created. You can login to your account
			using the link given below :
            </p>
    		<p><?php //echo Html::a(Html::encode($Link), $Link) ?></p>

         </td>
   </tr>
 <!--body end-->
<?= $this->render ( 'footer.php' );?>
  
  