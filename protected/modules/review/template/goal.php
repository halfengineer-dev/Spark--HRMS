<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <?php echo $model->manager->full_name;?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;">New goal is created for <?php echo $model->user->full_name;?>
            </p>
           <p style="text-align: left; margin-bottom: 8px;"><strong>Goal- </strong> <?= $model->title; ?></p>
         </td>
   </tr>
 <!--body end-->
<?= $this->render ( 'footer.php' );?>
  