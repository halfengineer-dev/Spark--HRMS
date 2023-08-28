<?php
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body>
	<h3 style="text-align: center">Responsibility Letter</h3>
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
		
		
		<tr>
			<td width="33.33%">Working Hours</td>
			<td width="33.33%"><?= (($model->currentRoaster)?$model->currentRoaster->working_hours:'') . ' Hours ';?>
			</td>
		
		
		<tr>
			<td width="33.33%">Working In Night Shift</td>
			<td width="33.33%"><?php

    if ($model->currentRoaster && $model->currentRoaster->working_in_night_shift == 0) {
        echo "No";
    } else {
        echo "Yes";
    }

    ?>
		</td>
		
		
		<tr>
			<td width="33.33%">Reporting Manager</td>
			<td width="33.33%"><?= $model->user->department->manager; ?></td>
		</tr>
		<tr>
			<td width="33.33%">Lunch Timings</td>
			
			<?php

    $lunch_start_time = '';
    $lunch_end_time = '';
    
   
    if ($model->currentRoaster && $model->currentRoaster->lunch_start_time) {
        $lunch_start_time = Yii::$app->formatter->asTime($model->currentRoaster->lunch_start_time);
    }
    if ($model->currentRoaster && $model->currentRoaster->lunch_end_time) {
        $lunch_end_time = Yii::$app->formatter->asTime($model->currentRoaster->lunch_end_time);
    }
    ?>
			<td width="33.33%"><?php echo $lunch_start_time;?> to <?php echo $lunch_end_time;?></td>
		</tr>
	</table>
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