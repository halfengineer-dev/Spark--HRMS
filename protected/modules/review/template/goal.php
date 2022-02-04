<?php
use app\models\User;

/**
 *
 * @var yii\web\View $this
 * @var app\models\search\User $searchModel
 */
?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
            <?php
            if($model->user->id == $model->manager_id)
            {?>
            <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <?php echo $model->manager->full_name;?>,</h3>
            <p style="text-align: left;">New goal is created for <?php echo $model->user->full_name;?>
            </p>
            <p style="text-align: left;margin-bottom: 8px;"><strong>Goal- </strong> <?= $model->title; ?></p>            
             <?php }else{?>
            <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <?php echo yii::$app->user->identity->full_name;?>,</h3>
            <p style="text-align: left;">State is changed for <?php echo $model->user->full_name;?>
            </p>
           <p style="text-align: left;margin-bottom: 8px;"><strong>Goal- </strong> <?= $model->title; ?></p>
           <?php }?>
         </td>
   </tr>
 <!--body end-->
  