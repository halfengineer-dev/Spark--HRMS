<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?php $date = date("Y-m-d", strtotime("-1 day"));?>

<tr>
	<td style="padding:20px 40px">
		 <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;">Hello <?php echo $model->user->full_name; ?> !</h3>
		  <p style="text-align: left;">Following is your Attendance Report of Day - <b><?php echo $model->day; ?></b>. </p>
		  <p style="text-align: left;"><b><?php echo $msg; ?></b>. </p>
		 <p style="text-align: left;">
			Total Working Hours : <?php echo $model->getTotalWorkHours();?>
		</p>
		<table  cellspacing="0" cellpadding="0" border="1" class="release_sheet">
		<thead>
			<tr>
     			<th>Event Type</th>
     			<th>Event Time</th>
     		</tr>
		</thead>
		<tbody>
			<?php 
			$events = $model->getEvents();
		    	  foreach($events->each() as $event) {	 
		    ?>
			<tr>
     			
     			<td><?php echo $event->getType(); ?></td>
     			<td><?php echo Yii::$app->formatter->asTime($event->time); ?></td>
     		
  			</tr>
  			<?php } ?>
		</tbody>
		</table>
	</td>
</tr>

  