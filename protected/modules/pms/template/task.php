<?php

/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<?= $this->render ( 'header.php' );?>



<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <span><?php echo $model->assignTo->full_name;?></span>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><?php 
            if(! empty($content)){
                echo $content;
            }
            ?>
            </p>
             <p><strong>Project :</strong> <?= $model->project->title; ?></p>
               <p><strong>Task :</strong> <?=  $model->linkify();?></p>
               <p><strong>Assigned To  :</strong> <?=  $model->assignTo->linkify();?></p>
               <p><strong>Created by  :</strong> <?=  $model->createdBy->linkify();?></p>
               <p><strong>Managed by  :</strong> <?=  Yii::$app->user->identity->linkify();?></p>
               
         </td>
   </tr>
 <!--body end-->


<?= $this->render ( 'footer.php' );?>
  