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
			<td width="50%">Emp. Code</td>
			<td width="50%"><?php echo $model->emp_code;?></td>
		</tr>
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
			<td width="33.33%">Working Hours</td>
			<td width="33.33%"><?php echo $model->getWorkingType();?></td>
		</tr>
		<tr>
			<td width="33.33%">Company</td>
			<td width="33.33%"><?php echo $model->company->title;?></td>
		</tr>
	</table>
   <?php
}
?>
	<br>

</body>
</html>