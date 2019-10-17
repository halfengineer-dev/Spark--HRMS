<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<?php $date = date("Y-m-d", strtotime("-1 day"));?>

<tr>
	<td>
		 <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello <?php echo $model->full_name; ?> !</h3>
		  <p style="text-align: left; margin-bottom: 8px;">Following is your Attendance Report of Day - <b><?php echo $date; ?></b>. </p>
		 <p style="text-align: left; margin-bottom: 8px;">
			Total Working Hours : <?php echo $model->getUserWorkTime ( $date );?>
		</p>
	</td>
</tr>

<tr>

	<td align="left">
	<table  cellspacing="0" cellpadding="0" border="1" class="release_sheet">
		<thead>
			<tr>
     			<th>Event Type</th>
     			<th>Event Time</th>
     		</tr>
		</thead>
		<tbody>
			<?php 
		    	  foreach($events as $event) {	 
		    ?>
			<tr>
     			
     			<td><?php echo $event->getType(); ?></td>
     			<td><?php echo date('H:i a',strtotime($event->time)); ?></td>
     		
  			</tr>
  			<?php } ?>
		</tbody>
		</table>

	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  