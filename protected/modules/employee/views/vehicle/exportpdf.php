<?php
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Visitor Detail</title>
</head>
<body>
	<table width="100%">
		<tr>
			<td style="text-align: center;"><img
				style="width: 100px; padding: 0;"
				src="<?php echo Yii::$app->view->theme->basePath . '/img/toxsl_logo.png' ?>"
				alt="company logo"></td>
		</tr>

	</table>
	<h3 style="text-align: center">Four Wheeler Vehicles List</h3>

	<table width="100%" border="1" style="border-collapse: collapse"
		cellpadding="7">

		<tr>
			<th align="left" width="12%">Sr. No.</th>
			<th align="left">Vehicle No.</th>
			<th align="left">Vehicle Type</th>
			<th align="left">Employee</th>
			<th align="left">Parking Slot</th>
		</tr>
         <?php
        $counter = 1;
        foreach ($vehicles->each() as $vehicle) {
            ?>
         <tr>
			<td><?php echo $counter;?></td>
			<td><?php echo $vehicle->vehicle_no;?></td>
			<td><?php echo $vehicle->getType();?></td>
			<td><?php echo $vehicle->user->full_name;?></td>
			<td><?php echo '' ?></td>
		</tr>
         <?php
            $counter ++;
        }
        ?>
      </table>
	<h3 style="text-align: center">Two Wheeler Vehicles List</h3>

	<table width="100%" border="1" style="border-collapse: collapse"
		cellpadding="7">

		<tr>
			<th align="left" width="12%">Sr. No.</th>
			<th align="left">Vehicle No.</th>
			<th align="left">Vehicle Type</th>
			<th align="left">Employee</th>
			<th align="left">Parking Slot</th>
		</tr>
         <?php
        $counter = 1;
        foreach ($models->each() as $model) {
            ?>
         <tr>
			<td><?php echo $counter;?></td>
			<td><?php echo $model->vehicle_no;?></td>
			<td><?php echo $model->getType();?></td>
			<td><?php echo $model->user->full_name;?></td>
			<td><?php echo '' ?></td>
		</tr>
         <?php
            $counter ++;
        }
        ?>
      </table>

</body>
</html>