<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$Link = $user->getVerified();
?>
<?= $this->render ( 'header.php' );?>
   <!-------------------body start---------------------------->
               <tr>
                  <td style="padding: 20px 40px">
                    <p style="text-align: left;"><span>Welcome </span><?php echo  Html::encode($user->full_name) ?> , You are now part of team.</p>
                    <p style="text-align: left;">Your login Credentials are :</p>
                    <p><strong>Email : </strong> <?php echo $user->email;?> </p>
                    <p>Follow the link :</p>
                    <p><?= Html::a(Html::encode($Link), $Link) ?></p>
                 </td>
              </tr>
              <!-------------------body end---------------------------->
              
              
<?= $this->render ( 'footer.php' );?>


