<?php
use app\modules\attendance\models\LeaveRequest;
?>
	<div class="card">
		<div class="card-body">
			<div class="content-section">

<div><h4 class="text-center" style="text-align:center;"><strong><u>Attendance Sheet</u></strong></h4></div>
	<div id="page">

		<table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
			<tr bgcolor="#ccc">
				<td colspan="7" width="100%" style="text-align:center;"><b> <?php

    echo $company->legal_name;
    ?> </b></td>
			</tr>
			<tr bgcolor="#ccc">
				<td colspan="7" width="100%" style="text-align:center;"><b><?=$users->full_name?></b> <?='(' . date('F Y', strtotime($date)) . ')';?></td>
			</tr>
			<tr align="center">
				<td class="subheading centertxt" width="5%">S.NO.</td>
				<td class="subheading centertxt" width="25%">Date</td>
				<td class="subheading centertxt" width="25%">Shift</td>
				<td class="subheading centertxt" width="15%">Time In</td>
				<td class="subheading centertxt" width="15%">Time Out</td>
				<td class="subheading centertxt" width="15%">Status</td>
			</tr>
			<?php
foreach ($record->each() as $key => $rec) {
    ?>
			<tr align="center">
		        <td class="centertxt"><?=$key + 1?></td>
				<td class="centertxt"><?=$rec->day;?></td>
				<td class="centertxt"><?=$users->profile->getWorkingHours();?></td>
				<td class="centertxt"><?=Yii::$app->formatter->asTime($rec->in_time);?></td>
				<td class="centertxt"><?=Yii::$app->formatter->asTime($rec->out_time);?></td>
    			<td class="centertxt"><?=$rec->getState()?></td>
			</tr>
			<?php
}
?>
		</table>

	</div>

			</div>
		</div>
	</div>

