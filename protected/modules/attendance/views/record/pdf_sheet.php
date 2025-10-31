<?php
use app\modules\attendance\models\LeaveRequest;
?>
<div class="card">
	<div class="card-body">
		<div class="content-section">

			<div>
				<h4 class="text-center" style="text-align: center;">
					<strong><u>Attendance Sheet</u></strong>
				</h4>
			</div>
			<div>
				<b>Total Employee : <?php echo $totalEmployee?></b>
			</div>
			<div>
				<b>Present employee : <?php echo $presentEmployee?></b>
			</div>
			<div>
				<b>Today Leave employee : <?php echo $onLeave?></b>
			</div>
			<br>
			<div id="page">

				<table align="center" width="100%" border="1" cellspacing="0"
					cellpadding="5px" class="table-bordered">
					<tr bgcolor="#ccc">
						<td colspan="7" width="100%" style="text-align: center;"><b> <?php

    echo $company->legal_name;
    ?> </b></td>
					</tr>
					<tr bgcolor="#ccc">
						<td colspan="7" width="100%" style="text-align: center;"><b>Date : <?php

    echo date('d F Y', strtotime($date)) . " ( " . date('l', strtotime($date)) . " )";
    ?></b></td>
					</tr>
					<tr align="center">
						<td class="subheading centertxt" width="10%">User ID</td>
						<td class="subheading centertxt" width="30%">Name</td>
						<td class="subheading centertxt" width="25%">Shift</td>
						<td class="subheading centertxt" width="15%">Time In</td>
						<td class="subheading centertxt" width="15%">Signature</td>
						<td class="subheading centertxt" width="15%">Time Out</td>
						<td class="subheading centertxt" width="15%">Signature</td>
					</tr>
			<?php

foreach ($users->each() as $user) {
    if ($user->role_id != 0) {
        $leave_request = LeaveRequest::isOnLeave($user->id, $date);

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
        ?>
			<tr align="center">
						<td class="centertxt"><?php

        echo $user->id;
        ?></td>
						<td class="centertxt"><?php

        echo $user->full_name;
        ?></td>
						<td class="centertxt"><?php

        echo $user->profile->getWorkingHours();
        ?></td>
						<td class="centertxt"><?php

        echo $leave;
        ?></td>
						<td class="centertxt"><?php

        echo $leave;
        ?></td>
						<td class="centertxt"><?php

        echo $leave;
        ?></td>
						<td class="centertxt"><?php

        echo $leave;
        ?></td>
					</tr>
			<?php

}
}

?>
		</table>

			</div>

		</div>
	</div>
</div>

