<?php
use app\modules\overtime\models\Employee;

?>
<div class="card">
	<div class="card-body">
		<div class="content-section clearfix">

			<div>
				<h4 class="text-center" style="text-align: center;">
					<strong><u>Saturday Employee Sheet</u></strong>
				</h4>
			</div>
			<div id="page">

				<table align="center" width="100%" border="1" cellspacing="0"
					cellpadding="5px" class="table-bordered">

					<tr bgcolor="#ccc">
						<td colspan="7" width="100%" style="text-align: center;"><b>Date : <?php echo date('d F Y',strtotime($model->date)) ." ( ". date('l',strtotime($model->date))." )";?></b></td>
					</tr>
					<tr align="center">
						<td width="15%">S.No</td>
						<td width="30%">Name</td>
						<td width="15%">Department</td>
						<td width="20%">Availability</td>
						<td width="20%">Pending Tasks</td>
						<td width="20%">Is Payable</td>
						<td width="20%">Confirmed By</td>
					</tr>
			<?php
$sno = 0;
foreach ($users->each() as $user) {

    ?>
			          <tr align="center">
						<td><?php echo ++ $sno; ?></td>
						<td><?php echo $user->user->full_name; ?></td>
						<td><?php echo $user->user->department; ?></td>
						<td><?php echo $user->durationType; ?></td>
						<td><?php echo Employee::getPendingTaskCount($user->user_id); ?></td>
						<td><?php echo ($user->is_payable == 1) ? 'Yes' : 'No'; ?></td>
						<td><?php echo $user->getConfirmedBy(); ?></td>
					</tr>
			<?php
}
?>
		</table>
			</div>

		</div>