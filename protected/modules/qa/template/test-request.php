<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<!--body-->

    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom:20px;">Dear <span><?php echo $model->assignTo->full_name;?></span>,</h3>
           <p style="text-align: left; margin-bottom: 8px;">New Test-Request Created : <?php echo $model->title?> 
             <p><strong>Project :</strong> <?= $model->project->title; ?></p>
               <p><strong>Test Request :</strong> <?=  $model->linkify();?></p>
                 <p><strong>Assigned To  :</strong> <?=  $model->assignTo->linkify();?></p>
               <p><strong>Created by  :</strong> <?=  $model->createdBy->linkify();?></p>
              
            </p>
         </td>
   </tr>

 <!--body end-->
  