<?php

/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom:20px;">Dear <span><?php echo $model->assignTo->full_name;?></span>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><?php 
            if(! empty($content)){
                echo $content;
            }
            ?>
            </p>
             <p><strong>Project :</strong> <?= $model->project->title; ?></p>
               <p><strong>Task :</strong> <?=  $model->linkify(null, true);?></p>
               <p><strong>Assigned To  :</strong> <?=  $model->assignTo->linkify(null, true);?></p>
               <p><strong>Created by  :</strong> <?=  $model->createdBy->linkify(null, true);?></p>
               <p><strong>Managed by  :</strong> <?=  Yii::$app->user->identity->linkify(null, true);?></p>
               
         </td>
   </tr>
 <!--body end-->
