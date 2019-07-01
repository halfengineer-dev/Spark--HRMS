<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<?php $date = date("Y-m-d", strtotime("-1 day"));?>
<tr>
	<td><h4>Hello</h4>
		<p class="feedback">Following is the Attendance Report of Day - <b><?php echo $date; ?></b>. </p>	
	</td>
</tr>
<tr>
	<td>
		<table  cellspacing="0" cellpadding="0" border="1" class="release_sheet">
		<thead>
			<tr>
     			
     			<th>User</th>
     			<th>In Time</th>
     			<th>Out Time</th>
     			<th>Work Time</th>
     		
  			</tr>
		</thead>
		<tbody>
			<?php 
		    	  foreach($models as $attendance) {	 
		    ?>
			<tr>
     			
     			<td><?php echo $attendance->user->full_name; ?></td>
     			<td><?php echo $attendance->getInTimeOptions(); ?></td>
     			<td><?php echo $attendance->getOutTimeOptions(); ?></td>
     			<td><?php echo $attendance->getTotalTime(); ?></td>
     		
  			</tr>
  			<?php } ?>
		</tbody>
		</table>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  