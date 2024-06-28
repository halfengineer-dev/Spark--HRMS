<?php
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;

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
			<td colspan="9" width="100%" style="text-align: center;"><b> <?php echo $company->legal_name; ?> </b></td>
		</tr>
		<tr style="background: #e0efe078">
			<td colspan="9" width="100%" style="text-align: center;"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date("H:i:s",time())." )";?></b></td>
		</tr>
		<tr align="center">
			<td class="subheading centertxt" width="10%">Promis ID</td>
			<td class="subheading centertxt" width="20%">Name</td>
			<td class="subheading centertxt" width="15%">Shift</td>
			<th class="subheading centertxt" width="15%">Roaster</th>
			<td class="subheading centertxt" width="10%">State</td>
			<td class="subheading centertxt" width="10%">In Time</td>
			<td class="subheading centertxt" width="10%">Department</td>
			<td class="subheading centertxt" width="15%">Comments</td>
			<td class="subheading centertxt" width="20%">Last 30 Days Record <br>(<?= date('Y-m-d', strtotime("-29 days"))?> - <?= date('Y-m-d')?>)</td>
		</tr>
			<?php

foreach ($users->each() as $user) {

    if ($user->user->role_id != 0) {
        $leave_request = LeaveRequest::isOnLeave($user->user->id, $date);
        if ($leave_request != null) {
            if ($leave_request->is_halfday == 0 && $leave_request->is_shortleave == 0) {
                $leave = '<small class="table-danger">On Leave</span>';
            } elseif ($leave_request->is_halfday == 1) {
                $leave = '<small class="table-danger">On HalfDay</span>';
            } elseif ($leave_request->is_shortleave == 1) {
                $leave = '<small class="table-danger">On ShortLeave</span>';
            }
        } else {
            $leave = null;
        }
        $full_present = Record::getTotalPresentDays($user->user->id, date('Y-m-d', strtotime("-30 days")));
        $half_present = Record::getTotalPresentDays($user->user->id, date('Y-m-d', strtotime("-30 days")), true);
        $present = $full_present + ($half_present / 2);
        $absent = Record::getRecordCount($user->user->id, Record::STATE_ABSENT, date('Y-m-d', strtotime("-30 days")));
        $on_leave = Record::getRecordCount($user->user->id, Record::STATE_LEAVE, date('Y-m-d', strtotime("-30 days")));
        $message = 'Present: ' . $present . '<br>' . 'Absent: ' . $absent . '<br>' . 'On Leave: ' . $on_leave;
        ?>
			<tr align="center">
			<td class="centertxt"><?php echo $user->user->id; ?></td>
			<td class="centertxt"><?php echo $user->user->linkify(null,true); ?></td>
			<td class="centertxt"><?php echo $user->getShiftType();?></td>
			<td class="centertxt"><?php  echo ( $user->user->profile) ? $user->user->profile->getWorkingHours() : '';?></td>
			<td class="centertxt"><?php echo $user->getState(); ?></td>
			<td class="centertxt"><?php echo ($user->in_time) ? date("H:i:s",$user->in_time) : ""; ?></td>
			<td class="centertxt"><?php echo $user->user->department; ?></td>
			<td class="centertxt"><?php echo $leave ?></td>
			<td class="centertxt"><?php echo $message ?></td>
		</tr>
			<?php
    }
}

?>
		</table>
</div>