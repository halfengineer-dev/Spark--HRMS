<?php
use app\modules\payroll\models\SettingsForm;

?>
<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Visitor Detail</title>
<link type="text/css" media="print" rel="stylesheet" href="css.css">
<style type="text/css">
.float-end {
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
	<h3 class="tg-amwm">Salary Sheet</h3>
	<br>
	<?php
foreach ($models as $model) {
    ?>

		<table width="100%" style="border-collapse: collapse" border="1"
		cellpadding="3">

		<tr>
			<td>Name : <?php echo $model->employee->full_name; ?></td>
			<td>Department : <?php echo $model->employee->user->department; ?></td>
		</tr>

		<tr>
			<td>Designation : <?php echo $model->employee->designation; ?></td>
			<td>Date Of Joining : <?php echo $model->employee->joining_date; ?></td>
		</tr>

	</table>
	<br>
	<br>
	<table width="100%" style="border-collapse: collapse" border="1"
		cellpadding="3">
		<tr>
			<td style="background: #e6e6e6">Component</td>
			<td colspan="2" align="center" style="background: #e6e6e6">Amount
				(INR)</td>
		</tr>
		<tr>
			<td></td>
			<td>Monthly</td>
			<td>Annualy</td>
		</tr>
		<tr>
			<td>Basic</td>
			<td> <?php echo $model->basic; ?></td>
			<td> <?php echo $model->basic * 12; ?></td>
		</tr>
		<tr>
			<td>HRA</td>
			<td> <?php echo $model->hra; ?></td>
			<td> <?php echo $model->hra * 12; ?></td>
		</tr>
		<tr>
			<td>Other</td>
			<td> <?php echo $model->others; ?></td>
			<td> <?php echo $model->others * 12; ?></td>
		</tr>
		<tr>
			<td>Conveyance Allowance</td>
			<td> <?php echo $model->conveyance_allowance; ?></td>
			<td> <?php echo $model->conveyance_allowance * 12; ?></td>
		</tr>
		<tr>
			<td>Medical</td>
			<td> <?php echo $model->medical; ?></td>
			<td> <?php echo $model->medical * 12; ?></td>
		</tr>
		<tr>
			<td>Gratuity</td>
			<td> <?php echo $model->gratuity; ?></td>
			<td> <?php echo $model->gratuity * 12; ?></td>
		</tr>
		<tr>
			<td>Gross</td>
			<td> <?php echo $model->gross; ?></td>
			<td> <?php echo $model->gross * 12; ?></td>
		</tr>
		<tr>
			<td colspan="3" align="center" style="background: #e6e6e6">Employee
				Deductions</td>
		</tr>
		<tr>
			<td>PF</td>
			<td> <?php echo $model->pf; ?></td>
			<td> <?php echo $model->pf * 12; ?></td>
		</tr>
		<tr>
			<td>ESI</td>
			<td> <?php echo $model->esi; ?></td>
			<td> <?php echo $model->esi * 12; ?></td>
		</tr>
		<tr>
			<td>Loyalty Bonus*</td>
			<td> <?php echo $model->loyalty_bonus; ?></td>
			<td> <?php echo $model->loyalty_bonus * 12; ?></td>
		</tr>
		<tr>
			<td>Professional Tax</td>
			<td> <?php echo $model->pt; ?></td>
			<td> <?php echo $model->pt * 12; ?></td>
		</tr>
		<tr>
			<td>TDS*</td>
			<td> <?php echo $model->tds; ?></td>
			<td> <?php echo $model->tds * 12; ?></td>
		</tr>
		<tr>
			<td>Insurance</td>
			<td> <?php echo $model->insurance; ?></td>
			<td> <?php echo $model->insurance * 12; ?></td>
		</tr>
		<tr>
			<td colspan="3" align="center" style="background: #e6e6e6">Employer
				Contributions</td>
		</tr>
		<tr>
			<td>PF</td>
			<td> <?php echo $model->employer_pf; ?></td>
			<td> <?php echo $model->employer_pf * 12; ?></td>
		</tr>
		<tr>
			<td>ESI</td>
			<td> <?php echo $model->esi; ?></td>
			<td> <?php echo $model->esi * 12; ?></td>
		</tr>
			<?php if ((new SettingsForm())->enable_meal){ ?>
    <tr>
			<td>Meal Benefits</td>
			<td><?php echo $model->meal_benefits; ?></td>
			<td><?php echo $model->meal_benefits * 12; ?></td>
		</tr>
<?php } ?>
			<tr>
			<td>Gratuity*</td>
			<td> <?php echo $model->gratuity; ?></td>
			<td> <?php echo $model->gratuity * 12; ?></td>
		</tr>
		<tr>
			<td>CTC</td>
			<td> <?php echo $model->ctc; ?></td>
			<td> <?php echo $model->ctc * 12; ?></td>
		</tr>
		<tr>
			<td>NTH</td>
			<td> <?php echo $model->inHand; ?></td>
			<td> <?php echo $model->inHand * 12; ?></td>
	
	</table>
	<br>
	<br>
	<br>
	<br>
	<br>
	<table width="100%">
		<tr>
			<td>Place :</td>
			<td align="right">Signature</td>
		</tr>
		<tr>
			<td colspan="2">Date : <?= date('Y-m-d') ?></td>
		</tr>
	</table>


		<?php
}
?>
	<br>

</body>

</html>