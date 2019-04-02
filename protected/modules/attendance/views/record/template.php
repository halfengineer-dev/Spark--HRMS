<?php
use app\modules\attendance\models\Record;
use app\modules\attendance\models\LeaveRequest;
use app\models\User;
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
html,body {
	font-family: 'arial';
	margin: 0 auto;
	color: black;
	font-size: 1.000em;
	background: none repeat scroll 0 0 grey;
}

#page {
	background-color: white;
	width: 100%;
	margin: 0 auto;
	color: black;
	padding: 20px;
}

.heading {
	color: black;
	font-size: 1.3em;
	text-align: left;
	text-transform: uppercase;
	vertical-align: top;
}

.subheading {
	font-weight: bold;
}

table {
	width: 100%;
	border-collapse: collapse;
}

th {
	text-align: left;
	font-weight: bold;
	font-size: 1.167em;
	width: 29%;
}

td {
	text-align: left;
	padding: 5px;
}

.title1 {
	color: black;
	font-size: 1.833em;
	text-align: left;
	text-transform: uppercase;
}

.righttxt {
	text-align: right;
}

.lefttxt {
	text-align: left;
}

.tbl {
	width: 700px;
}

.centertxt {
	text-align: center;
}

.footnote {
	color: #a2a2a2;
	font-size: 9px;
	text-align: right;
	margin-top: 50px;
	padding: 5px;
}

.tbltd {
	border: 1px sold black;
}

.color-blue {
	color: #3083B4;
}

.righttxt img {
	float: right;
}

.righttxt {
	text-align: right;
}

.heading {
	text-align: center;
	color: #fff;
	background: #888;
	font-size: 20px;
	padding: 5px 0;
	font-family: open sans;
}

.no-padding td {
	padding: 0;
}

.no-padding {
	width: 100%;
	float: right;
}

.total tr:last-child {
	border-bottom: none;
}
</style>
<title>AttendanceSheet.<?php echo date('Y-m-d');?></title>
</head>
<body>
	<div><h4 class="text-center" style="text-align:center;"><strong><u>Attendance Sheet</u></strong></h4></div>
	<div id="page">
	
		<table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
			<tr bgcolor="#ccc">
				<td colspan="6" width="100%" style="text-align:center;"><b> <?php echo $company_name; ?> </b></td>
			</tr>
			<tr bgcolor="#ccc">
				<td colspan="6" width="100%" style="text-align:center;"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date('l',strtotime($date))." )";?></b></td>
			</tr>
			<tr align="center">
				<td class="subheading centertxt" width="10%">User ID</td>
				<td class="subheading centertxt" width="30%">Name</td>
				<td class="subheading centertxt" width="15%">Time In</td>
				<td class="subheading centertxt" width="15%">Signature</td>
				<td class="subheading centertxt" width="15%">Time Out</td>
				<td class="subheading centertxt" width="15%">Signature</td>
			</tr>
			<?php foreach($users as $user) {
				   if($user->role_id != User::ROLE_ADMIN){
				  	$leave_request = LeaveRequest::isOnLeave($user->id, $date);
				  	
				  	if($leave_request != null){
				  	    print_r($leave_request);exit;
				  		if($leave_request->is_halfday == 0 && $leave_request->is_shortleave == 0){
				  			$leave = '<small class="lesshour">On Leave</span>';
				  		}
				  		elseif($leave_request->is_halfday == 1){
				  			$leave = '<small class="lesshour">On HalfDay</span>';
				  		}
				  		elseif($leave_request->is_shortleave == 1){
				  			$leave = '<small class="lesshour">On ShortLeave</span>';
				  		}
				  	}else{
				  		$leave = null;
				  	}
				  //print_r($user);exit;
			?>
			<tr align="center">
				<td class="centertxt"><?php echo $user->id; ?></td>
				<td class="centertxt"><?php echo $user->full_name; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
			</tr>
			<?php } }?>
		</table>
	
	</div>
</body>
</html>
