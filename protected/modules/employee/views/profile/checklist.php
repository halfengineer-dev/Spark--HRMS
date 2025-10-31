<?php
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Checklist</title>
<link type="text/css" media="print" rel="stylesheet" href="css.css">
<style type="text/css">
.float-end {
	text-align: right;
}

body {
	font-size: 18px; /* default 14px → larger text */
}
img {
	max-width: 100px;
}

.main-outer {
	background-color: #fbfbfb;
	background-position: center center;
	background-size: 300px auto;
	padding: 80px;
	max-width: 1200px;
	margin: 0 auto; 
}


.bold {
	font-weight: 900;
}

table {
	border-collapse: collapse;
	width: 100%;
}

table, th, td {
	border: 1px solid black;
}

.noborder {
	border: none !important;
}

.tg-amwm {
	font-weight: bold;
	text-align: center;
	vertical-align: top;
}

.tg-yw4l {
	vertical-align: top;
	text-align: center;
	font-size: 20px;
}

.checklist-table th, .checklist-table td {
	font-size: 14px;
	padding: 8px;
	vertical-align: top;
}


</style>
</head>
<body>
	<h3 class="tg-amwm">User's Checklist</h3>

	<table class="noborder">
		<tr>
			<td class="noborder">
				<table cellpadding="10">
					<tr>
						<td style="font-size: 14px;" width="50%"><b>Employee ID</b>: <?= $model->emp_code ?></td>
						<td style="font-size: 14px;" width="50%"><b>Employee Name</b>: <?= $model->full_name ?></td>
					</tr>
					<tr>
						<td style="font-size: 14px;" width="50%"><b>Date of Joining</b>: <?= Yii::$app->formatter->asDate($model->joining_date) ?></td>
						<td style="font-size: 14px;" width="50%"><b>Department</b>: <?= $model->type_id ?></td>
					</tr>
					<tr>
						<td style="font-size: 14px;" width="50%"><b>Probation Till</b>: <?= $model->probation_till ?></td>
						<td style="font-size: 14px;" width="50%"><b>Probation Completed</b>: <?= $model->probation_completed ?></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td class="noborder"><br>
			<br></td>
		</tr>
		<tr>
			<td class="noborder">
				<h3 class="tg-amwm">Document Checklist for Employee Details</h3>
				<br>

				<table class="checklist-table">
					<thead
						style="background-color: #f2f2f2; text-align: center; font-weight: bold;">
						<tr>
							<th>S.No.</th>
							<th>Source</th>
							<th>Documents</th>
							<th>Remarks</th>
							<th>Issued By</th>
							<th>Date</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>1.</td>
							<td>Company Details</td>
							<td>Joining Form<br>Photograph<br>Offer Letter<br>Appointment
								Letter<br>Cheque No.
							</td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>2.</td>
							<td>Education</td>
							<td>12th Certificate<br>Graduation Certificate<br>PG Certificate<br>Any
								Other Degree<br>Provisional Degree
							</td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>3.</td>
							<td>Last Job Details</td>
							<td>Appointment Offer Letter<br>Salary Slip<br>Relieving Letter<br>Experience
								Letter
							</td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>4.</td>
							<td>ID Proof</td>
							<td>Aadhaar Card<br>PAN Card
							</td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td>5.</td>
							<td>Other Details</td>
							<td>Fitness Form<br>ICICI Account Number<br>JI Talent ID<br>Employee
								Satisfaction
							</td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</tbody>
				</table>

			</td>
		</tr>
	</table>
</body>
</html>
