<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			 <?php echo "Hello" ?></h3></td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
		     <?php echo "A Ticket has been created. Below are the details:-" ?></p><br>
		     <?php echo "Title:" , $model->title;?><br>
		      <?php echo "Description:" , $model->description;?><br>
		       <?php echo "Created By:" , $model->createdBy;?><br>
		        <?php echo "Assigned To:" ,  $model->assignTo;?><br>
	</td>
</tr>


<?= $this->render ( 'footer.php' );?>
  