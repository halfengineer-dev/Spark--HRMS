<?php

/* @var $this yii\web\View */
/* @var $user app\models\User */
?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;"><?php echo "Hello" ?>,</h3>
            <p style="text-align: left;"> <?php echo "Your Ticket has been rejected. Below are the details:-" ?>
            </p>
             <p><strong>Title :</strong>  <?php echo  $model->linkify(null, true);?></p>
               <p><strong>Description :</strong> <?php echo $model->description;?></p>
               <p><strong>Created By :</strong><?=  $model->createdBy->linkify(null, true);?></p>
               <p><strong>Assigned To :</strong> <?=  $model->assignTo->linkify(null, true);?></p>
         </td>
   </tr>
 <!--body end-->

