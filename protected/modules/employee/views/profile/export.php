<?php
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Visitor Detail</title>
<link type="text/css" media="print" rel="stylesheet" href="css.css">
<style type="text/css">
.pull-right {
	text-align: right;
}

img {
	max-width: 100px;
}

.main-outer {
	background-color: #fbfbfb;
	background-position: center center;
	background-size: 300px auto;
	padding: 50px;
}

.bold {
	font-weight: 900;
}

.tg-amwm {
	font-weight: bold;
	text-align: center;
	vertical-align: top
}

.tg-yw4l {
	vertical-align: top;
	text-align: center;
	font-size: 20px;
}
.
</style>
</head>
<body>
	<h3 class="tg-amwm">Responsibility Letter</h3>
	<span> Date : <?= date('Y-m-d') ?></span>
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
			<td width="50%"><?php echo $model->user->department;?></td>
		</tr>
		<tr>
			<td width="33.33%">Date Of Joining</td>
			<td width="33.33%"><?= $model->joining_date; ?></td>
		</tr>

		<tr>
			<td width="33.33%">Working Hours</td>
			<td width="33.33%"><?php echo $model->getWorkingType();?></td>
		</tr>

		<tr>
			<td width="33.33%">Reporting Manager</td>
			<td width="33.33%"><?= $model->user->department->manager; ?></td>
		</tr>

	

	</table>
	<br>
	<h3 style="text-align:center;"><span style="border-bottom:1px solid #000;">Job Description</span></h3>
		<?= $model->job_description; ?>
		
	
	
   <?php
}
?>
	<br>

</body>
</html>