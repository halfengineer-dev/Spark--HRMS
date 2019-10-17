<?php
use app\modules\attendance\models\LeaveRequest;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<?php $date = date("Y-m-d");?>
  <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Attendance Report,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><?php echo "Below Inventory is in Low State. Place new Inventory Order to fix the issue." ?>
            </p>
           
         </td>
   </tr>
   <tr>
   	<td>
   	

<div id="page">

	<table align="center" width="100%" border="1" cellspacing="0"
		cellpadding="5px" class="table-bordered">
		<tr bgcolor="#ccc">
			<td colspan="6" width="100%" style="text-align: center;"><b> <?php echo $data['company']['legal_name']; ?> </b></td>
		</tr>
		<tr bgcolor="#ccc">
			<td colspan="6" width="100%" style="text-align: center;"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date('h:i:s',strtotime($date))." )";?></b></td>
		</tr>
		<tr align="center">
			<td width="15%">Promis ID</td>
			<td width="30%">Name</td>
			<td width="15%">State</td>
			<td width="25%">Department</td>
			<td width="15%">Comments</td>
		</tr>
			<?php

$users = $data['users'];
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
			<td class="centertxt"><?php echo $user->user->department; ?></td>
			<td class="centertxt"><?php echo $leave ?></td>
		</tr>
			<?php
    }
}

?>
		</table>
</div>
	
   	</td>
   </tr>
<?= $this->render ( 'footer.php' );?>
  