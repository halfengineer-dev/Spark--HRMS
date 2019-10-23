<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <?php echo $model->manager->full_name;?>,</h3>
            <p style="text-align: left;">New goal is created for <?php echo $model->user->full_name;?>
            </p>
           <p style="text-align: left;margin-bottom: 8px;"><strong>Goal- </strong> <?= $model->title; ?></p>
         </td>
   </tr>
 <!--body end-->
  