<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>



<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <span><?php echo $model->assignTo->full_name;?></span>,</h3>
            <p style="text-align: left; margin-bottom: 8px;">A Task has been assigned to you.
            </p>
             <p><strong>Project :</strong> <?= $model->project->title; ?></p>
               <p><strong>Task :</strong> <?=  $model->linkify();?></p>
               <p><strong>Assigned To  :</strong> <?=  $model->assignTo->linkify();?></p>
         </td>
   </tr>
 <!--body end-->


<?= $this->render ( 'footer.php' );?>
  