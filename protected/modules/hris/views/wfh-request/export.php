<?php
use app\modules\asset\models\Log;
use app\modules\pms\models\Task;
use app\modules\asset\models\WfhRequest;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Assets</title>
<link type="text/css" media="print" rel="stylesheet" href="css.css">
</head>
<body>
	 <?php
    foreach ($models as $model) {

        ?>
      <table width="100%" >
		<tr>
			<td align="center"><img
				src="<?php echo $this->theme->getUrl('img/toxsl_logo.png')?>">
				<h3 style="font-size: 24px; margin: 10px; text-align: center;">ToXSL
					Technologies Private Limited</h3>
				<p style="font-size: 14px; margin: 0; text-align: center;">C-127,
					2nd Floor, Phase 8 Industrial Area, Mohali, Punjab 160071</p></td>
		</tr>
		<tr>
			<td style="text-align: center; padding-top: 10px;"><br>
				<h5 style="font-weight: 400; text-align: center; font-size: 20px;">WFH Assets Request
					</h5> <br> <br></td>
		</tr>
		<tr>
			<td>
				<table width="100%" border="1" style="border-collapse: collapse">
					<tr>
						<td style="font-size: 14px;padding:10px" width="50%">Name :  <?php echo $model->assignTo->profile->full_name;?></td>
						<td style="font-size: 14px;padding:10px" width="50%">Designation :  <?php echo $model->assignTo->profile->designation;?></td>
					</tr>
					<tr>
						<td style="font-size: 14px;padding:10px" width="50%">Emp. Code :  <?php echo $model->assignTo->profile->emp_code;?></td>
						<td style="font-size: 14px;padding:10px" width="50%">Date :  <?php echo date('Y-m-d') ?></td>
					</tr>
					<tr>
						<td style="font-size: 14px;padding:10px" width="100%" colspan="2">Alternate Contact :  <?php echo $model->alternate_contact;?></td>
					</tr>
					<tr>
						<td style="font-size: 14px;padding:10px" width="100%" colspan="2">Address :  <?php echo $model->address;?></td>
					</tr>
					
					<tr>
			<td style="font-size: 14px;" width="100%" colspan="2">
				<table width="100%" style="border-collapse: collapse">
					<tr>
						<td style="font-size: 14px;border-right:1px solid #000;padding:10px" width="30%">Office Assets
						</td>
						<td style="font-size: 14px;border-right:1px solid #000;padding:10px" width="50%">
                        <?php echo $model->description;?>
                     </td>
						<td width="20%" style="padding:10px"></td>
					</tr>
					<tr>
						<td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="30%">IT Clearance</td>
						<td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="50%"><?= $dept_it->manager;?></td>
						<td style="font-size: 14px;padding:10px;border-top:1px solid #000" width="20%"></td>
					</tr>
					<tr>
						<td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="30%">HR Clearance</td>
						<td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="50%"><?= $dept_hr->manager;?></td>
						<td style="font-size: 14px;padding:10px;border-top:1px solid #000" width="20%"></td>
					</tr>
					<tr>
						<td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="30%">Manager Clearance</td>
						<td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="50%"></td>
						<td style="font-size: 14px;padding:10px;border-top:1px solid #000" width="20%"></td>
					</tr>
				</table>
			</td>
		</tr>
				</table>
			</td>
		</tr>

		
		<tr>
			<td><br> <br> <br> <br></td>
		</tr>
		<tr>
			<td>I have been issued these assets for work from home.</td>
		</tr>
		<tr>
			<td><br> <br> <br> <br></td>
		</tr>
		<tr>
			<td style="color: #000; font-size: 16px;">Signature</td>
		</tr>

	</table>
	<br>
	<br>
      <?php
    }
    ?>
      <br>
</body>
</html>
