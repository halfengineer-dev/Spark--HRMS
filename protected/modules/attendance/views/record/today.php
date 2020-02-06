<?php
use app\modules\attendance\models\LeaveRequest;

?>

<div>
	<h4 class="text-center" style="text-align: center;">
		<strong><u>Attendance Report</u></strong>
	</h4>
</div>
<div id="page">

	<table align="center" width="100%" border="1" cellspacing="0"
		cellpadding="5px" class="table-bordered">
		<tr style="background: #e0efe078">
			<td colspan="6" width="100%" style="text-align: center;"><b> <?php echo $company->legal_name; ?> </b></td>
		</tr>
		<tr style="background: #e0efe078">
			<td colspan="6" width="100%" style="text-align: center;"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date("H:i:s",time())." )";?></b></td>
		</tr>
		<tr align="center">
			<td class="subheading centertxt" width="15%">Promis ID</td>
			<td class="subheading centertxt" width="30%">Name</td>
			<td class="subheading centertxt" width="15%">State</td>
			<td class="subheading centertxt" width="15%">In Time</td>
			<td class="subheading centertxt" width="25%">Department</td>
			<td class="subheading centertxt" width="15%">Comments</td>
		</tr>
			<?php

foreach ($users->each() as $user) {

    if ($user->user->role_id != 0) {
        $leave_request = LeaveRequest::isOnLeave($user->user->id, $date);
        if ($leave_request != null) {
            if ($leave_request->is_halfday == 0 && $leave_request->is_shortleave == 0) {
                $leave = '<small class="lesshour">On Leave</span>';
            } elseif ($leave_request->is_halfday == 1) {
                $leave = '<small class="lesshour">On HalfDay</span>';
            } elseif ($leave_request->is_shortleave == 1) {
                $leave = '<small class="lesshour">On ShortLeave</span>';
            }
        } else {
            $leave = null;
        }
        ?>
			<tr align="center">
			<td class="centertxt"><?php echo $user->user->id; ?></td>
			<td class="centertxt"><?php echo $user->user->full_name; ?></td>
			<td class="centertxt"><?php echo $user->getState(); ?></td>
			<td class="centertxt"><?php echo ($user->in_time) ? date("H:i:s",$user->in_time) : ""; ?></td>
			<td class="centertxt"><?php echo $user->user->department; ?></td>
			<td class="centertxt"><?php echo $leave ?></td>
		</tr>
			<?php
    }
}

?>
		</table>
</div>