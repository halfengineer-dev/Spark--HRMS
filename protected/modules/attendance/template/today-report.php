<?php
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?php $date = date("Y-m-d");?>
  <tr>
        <td align="left" style="padding:20px 40px">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Attendance Report,</h3>
            <p style="text-align: left;"><?php echo "Following is the today's Attendance Report of Absent Users." ?>
            </p>
           
         </td>
   </tr>
   <tr>
   	<td style="padding:0px 40px 20px 40px">
          <div id="page">

          	<table align="center" width="100%" border="1" cellspacing="0"
          		cellpadding="5px" class="table-bordered">
          		<tr bgcolor="#f1f1f1">
          			<td colspan="7" width="100%" style="text-align: center;"><b> <?php echo $data['company']['legal_name']; ?> </b></td>
          		</tr>
          		<tr bgcolor="#f1f1f1">
          			<td colspan="7" width="100%" style="text-align: center;"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date('h:i:s',strtotime($date))." )";?></b></td>
          		</tr>
          		<tr align="center">
          			<td width="10%">Promis ID</td>
          			<td width="20%">Name</td>
          			<td width="15%">Shift</td>
          			<td width="10%">State</td>
          			<td width="10%">Department</td>
          			<td width="15%">Comments</td>
          			<td width="20%">Last 30 Days Record<br>(<?= date('Y-m-d', strtotime("-29 days"))?> - <?= date('Y-m-d')?>)</td>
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
                  $full_present = Record::getTotalPresentDays($user->user->id, date('Y-m-d', strtotime("-30 days")));
                  $half_present = Record::getTotalPresentDays($user->user->id, date('Y-m-d', strtotime("-30 days")), true);
                  $present = $full_present + ($half_present / 2);
                  $absent = Record::getRecordCount($user->user->id,Record::STATE_ABSENT,date('Y-m-d',strtotime("-30 days")));
                  $on_leave = Record::getRecordCount($user->user->id,Record::STATE_LEAVE,date('Y-m-d',strtotime("-30 days")));
                  $message = 'Present: ' . $present . '<br>' . 'Absent: ' . $absent . '<br>' . 'On Leave: ' . $on_leave;
                  ?> 
          			<tr align="center">
            			<td><?php echo $user->user->id; ?></td>
            			<td><?php echo $user->user->full_name; ?></td>
            			<td><?= ($user->user->profile->getWorkingHours())?$user->user->profile->getWorkingHours():'';?></td>
            			<td><?php echo $user->getState(); ?></td>
            			<td><?php echo $user->user->department; ?></td>
            			<td><?php echo $leave ?></td>
            			<td><?php echo $message ?></td>
          		</tr>
          			<?php
              }
          }

          ?>
          		</table>
          </div>
          	
   	</td>
   </tr>
  