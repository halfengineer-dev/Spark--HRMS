<?php
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body>
	<h2 style="text-align: center">Responsibility Letter</h2>
	  <?php
foreach ($models as $model) {
    ?>
<table width="100%" border="1" style="border-collapse: collapse"
		cellpadding="10">
		<tr>
			<td width="50%">Name</td>
			<td width="50%"><?php echo $model->full_name;?></td>
		</tr>
		<tr>
			<td width="50%">Designation</td>
			<td width="50%"><?php echo $model->designation;?></td>
		</tr>
		<tr>
			<td width="50%">Department</td>
			<td width="50%"><?php echo isset($model->user->department)? $model->user->department : '';?></td>
		</tr>

		<tr>
			<td width="33.33%">Date Of Joining</td>
			<td width="33.33%"><?= $model->joining_date; ?></td>
		
		
		
	</table>

<?php
    if (isset($model->currentRoaster)) {
		$roaster = $model->currentRoaster;
        ?>

	<h2 style="text-align: center">Roaster Effective From (<?php echo $roaster->effective_from_date; ?> to <?php echo $roaster->effective_till_date; ?>)</h2>

	<table width="100%" border="1" style="border-collapse: collapse"
		cellpadding="20">
		<tr>
			<td width="33.33%">Working Hours</td>
			<?php

    
        $start_time = Yii::$app->formatter->asTime($roaster->start_time, 'short');
   

        $end_time = Yii::$app->formatter->asTime($roaster->end_time, 'short');
  
    ?>
			<td width="33.33%"><?php echo $start_time;?> to <?php echo $end_time;?>
			</td>
		</tr>
		<tr>
			<td width="33.33%">Lunch Timings</td>
			
			<?php

    $lunch_start_time = Yii::$app->formatter->asTime($roaster->lunch_start_time, 'short');
   $lunch_end_time = Yii::$app->formatter->asTime($roaster->lunch_end_time, 'short');
    ?>
			<td width="33.33%"><?php echo $lunch_start_time;?> to <?php echo $lunch_end_time;?></td>
		</tr>
		<tr>
			<td width="33.33%">No. Of Working Saturday</td>
			<td width="33.33%"><?php echo$roaster->no_saturday_working; ?></td>
			<td width="33.33%">Saturday Payable</td>
			<td width="33.33%"> <?php echo$roaster->is_payable ? 'Yes' : 'No'; ?></td>
		</tr>

		<tr>
			<td width="33.33%">Leave Allowed</td>
			<td width="33.33%"> <?php echo$roaster->leaves_allowed ? 'Yes' : 'No'; ?></td>
			<td width="33.33%">Time Tracking Required</td>
			<td width="33.33%">  <?php echo$roaster->time_tracking_required ? 'Yes' : 'No'; ?></td>
		</tr>
		<tr>
			<td width="33.33%">Attendance Required</td>
			<td width="33.33%"> <?php echo$roaster->is_attendance_required ? 'Yes' : 'No'; ?></td>
			<td width="33.33%">Status Required</td>
			<td width="33.33%">  <?php echo$roaster->is_status_required ? 'Yes' : 'No'; ?></td>
		</tr>
		<tr>
			<td width="33.33%">Night Shift</td>
			<td width="33.33%"> <?php echo$roaster->working_in_night_shift ? 'Yes' : 'No'; ?></td>
		</tr>
	</table>
<?php }?>

	<br>
	<h3 style="text-align: center;">
		<span style="border-bottom: 1px solid #000;">Job Description</span>
	</h3>
		<?= $model->job_description; ?><br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>

	<table width="100%">

		<tr>
			<td>Place :</td>
			<td style="text-align: right; color: #000; font-size: 16px;">Acceptance
				& Signature of employee</td>
		</tr>
		<tr>
			<td colspan="2">Date :</td>
		</tr>
	</table>
<?php
}
?>

</body>
</html>