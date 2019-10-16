<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>

<!--body-->
<tr>
	<td><br></td>
</tr>
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Dear <span><?php echo $model->assignTo->full_name;?></span>,</h3>
           
             <p><strong>Project :</strong> <?= $model->project->title; ?></p>
              <p style="text-align: left; margin-bottom: 8px;">A New Test-Request <?php echo $model->title." Assigned to ". $model->assignTo ?> 
            </p>
         </td>
   </tr>
   <tr>
	<td><br></td>
</tr>
 <!--body end-->

<?= $this->render ( 'footer.php' );?>
  