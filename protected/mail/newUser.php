<?php
use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<?= $this->render ( 'header.php' );?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;" class="name">Hi <?php echo  Html::encode($admin->full_name) ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><strong>Name :</strong><?php echo  Html::encode($user->full_name) ?>
            </p>
            <p style="text-align: left; margin-bottom: 8px;"><strong>Email :</strong><?php echo  Html::encode($user->email) ?>
            </p>
        </td>
   </tr>
 <!--body end-->
  <?= $this->render ( 'footer.php' );?>
  
  