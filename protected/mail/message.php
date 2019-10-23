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
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;" class="name">Hi,</h3>
            <p style="text-align: left">Project: <?php echo $model->title;?>
            </p>
		       <p style="text-align: left"><?Php echo $content;?>
            </p>

         </td>
   </tr>
 <!--body end-->
<?= $this->render ( 'footer.php' );?>
  
  