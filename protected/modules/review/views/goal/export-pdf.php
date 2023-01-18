<?php
?>
<h5 class="text-right" align="right">
	Date : <?= date('d-m-Y')  ?>
</h5>
<h4 class="text-center" align="center">
	<strong><u>Review Summary</u></strong>
</h4>
<br>
<div class="clearfix"></div>
<table width="100%" border="1" cellspacing="0" cellpadding="10"
	class="table-bordered" style="border-collapse: collapse;"
	bordercolor="#999">

	<tr>
		<td width="25%"><strong>Name </strong></td>
		<td width="25%"><?php if(!empty($goal->user)){ echo $goal->user->full_name;}?></td>
		<td width="25%"><strong> Employee ID </strong></td>
		<td width="25%"><?php if(!empty($goal->user)){echo $goal->user->id; }?></td>
	</tr>
	<tr>
		<td width="25%"><strong> Designation</strong></td>
		<td width="25%"><?php if(!empty($goal->user->profile)){ echo $goal->user->profile->designation->title;} ?></td>
		<td width="25%"><strong> Reporting Manager </strong></td>
		<td width="25%"><?php echo $goal->getRelatedDataLink('manager_id')?></td>
	</tr>
	<tr>
		<td width="25%"><strong> Date of Joining </strong></td>
		<td width="25%"><?php if(!empty($goal->user->profile)){echo $goal->user->profile->joining_date;} ?></td>
		<td width="25%"><strong>Department </strong></td>
		<td width="25%"><?php if(!empty($goal->user)){ echo $goal->user->department;} ?></td>
	</tr>
</table>
<br>
<br>
<div>
	<table width="100%" cellpadding="10px" cellspacing="0" border="1"
		bordercolor="#999" style="border-collapse: collapse;">
		<tr>
			<td width="25%"><strong>Start Date</strong></td>
			<td width="25%"><?php if(!empty($goal)){ echo $goal->start_date ; }?></td>

		</tr>
		<tr>

			<td width="25%"><strong> End Date </strong></td>
			<td width="25%"><?php if(!empty($goal)){ echo $goal->end_date;} ?></td>
		</tr>
		<tr>
			<td width="25%"><b> Primary Targets </b></td>
			<td width="25%"><?php if(!empty($goal)){ echo $goal->primary_targets; }?></td>
		</tr>
		<tr>
			<td><b> Secondary Targets </b></td>
			<td><?php if(!empty($goal)){ echo $goal->secondary_targets; }?></td>

		</tr>
		<tr>
			<td><b> Other Targets </b></td>
			<td><?php if(!empty($goal)){ echo $goal->other_targets; }?></td>

		</tr>

	</table>

	<br> <br> <br> <br> <br> <br> <br> <br>
	<table width="100%">
		<tr>
			<td width="10%"><b>Signature(HR)</b></td>
			<td width="40%">___________________</td>
			<td width="10%"><b>Signature(CEO)</b></td>
			<td width="40%">___________________</td>
		</tr>
	</table>
</div>

