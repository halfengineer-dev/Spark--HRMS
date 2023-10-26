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
		
		
		<tr>
			<td width="33.33%">Working Hours</td>
			<?php

    $start_time = '';
    $end_time = '';

    if ($model->currentRoaster && $model->currentRoaster->start_time) {
        $start_time = Yii::$app->formatter->asTime($model->currentRoaster->start_time, 'short');
    }
    if ($model->currentRoaster && $model->currentRoaster->end_time) {
        $end_time = Yii::$app->formatter->asTime($model->currentRoaster->end_time, 'short');
    }
    ?>
			<td width="33.33%"><?php echo $start_time;?> to <?php echo $end_time;?>
			</td>
		</tr>
		<tr>
			<td width="33.33%">Lunch Timings</td>
			
			<?php

    $lunch_start_time = '';
    $lunch_end_time = '';

    if ($model->currentRoaster && $model->currentRoaster->lunch_start_time) {
        $lunch_start_time = Yii::$app->formatter->asTime($model->currentRoaster->lunch_start_time, 'short');
    }
    if ($model->currentRoaster && $model->currentRoaster->lunch_end_time) {
        $lunch_end_time = Yii::$app->formatter->asTime($model->currentRoaster->lunch_end_time, 'short');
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