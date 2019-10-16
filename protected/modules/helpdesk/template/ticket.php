<?php

/* @var $this yii\web\View */
/* @var $user app\models\User */
?>
<?= $this->render ( 'header.php' );?>


<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;"><?php echo "Hello" ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"> <?php echo "A Ticket has been created. Below are the details:-" ?>
            </p>
             <p><strong>Title :</strong>  <?php echo  $model->title;?></p>
               <p><strong>Description :</strong> <?php echo $model->description;?></p>
               <p><strong>Created By :</strong> <?php echo $model->createdBy;?></p>
               <p><strong>Assigned To :</strong> <?php echo $model->assignTo;?></p>
         </td>
   </tr>
 <!--body end-->



<?= $this->render ( 'footer.php' );?>
  