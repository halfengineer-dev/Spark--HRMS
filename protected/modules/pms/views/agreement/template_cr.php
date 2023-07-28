<style type="text/css">
.table-plan {
	border-collapse: collapse;
	width: 100%;
}

.table-plan td, .table-plan th {
	padding: 15px;
}
</style>
<font face="arial">
	<h2 align="center">Project Completion Report</h2>
	<p align="center">
		<b><?php
use app\modules\pms\models\Milestone;

echo $project->title;
?></b>
	</p>
	<p>
		<b><?php echo $project->getAbsoluteUrl();?></b>
	</p>
	<p>
		<b>Purpose of the application: <br></b>
	</p>
	<p>
		<b>Risk Factor:</b>
	</p>
	<p>
		<b>Reusability:</b>
	</p>
	</ul> <span><b>Technology to be used :</b></span>
	<table class="table-plan" border="1" width="100%"
		style="border-collapse: collapse" cellpadding="8">
		<tr>
			<td>S.No</td>
			<td>Platform</td>
			<td>Repository</td>
		</tr>
      <?php
    foreach ($platforms->each() as $key => $platform) {
        ?>
      <tr>
			<td><?php  echo ++$key;  ?></td>
			<td><?php  echo $platform->type->title;  ?></td>
			<td><?php echo $platform->repo_url; ?></td>
		</tr>
      <?php
    }
    ?>
   </table> <b>Milestone Terms:</b>

	<table class="table-plan" border="1" width="100%"
		style="border-collapse: collapse" cellpadding="8">
     <?php if($milestones){?>
		
			<tr>
			<td>S.No</td>
			<td>Deliverable</td>
			<td>Description</td>
			<td>Estimated Time</td>
			<td>Planned Start Date</td>
			<td>Planned End Date</td>
			<td>State</td>
		</tr>
         <?php
        foreach ($milestones as $key => $milestone) {
            ?>
         <tr>
			<td><?php echo ++$key;?>
            </td>
			<td><?php echo $milestone->title;?>
            </td>
			<td><?php echo $milestone->description;?>
            </td>
			<td><?php echo $milestone->estimated_time;?>
            </td>
			<td><?php echo $milestone->planned_start_date;?>
            </td>
			<td><?php echo $milestone->planned_end_date;?>
            </td>
			<td><?php echo $milestone->getStateBadge();?>
            </td>
		</tr>
         <?php }?>
     <?php }?> 
  </table>

	<p>
	
        Total Estimated Hours- <?php  echo $project->getTotalEstimatedTime();?></b>
		hours <br /> <br />
        Total Working Hours-  <?php echo $project->total_time;?></b>
		hours <br /> <br /> <b>Team Member’s Signatures:</b>
	</p>
	<table class="table-plan" border="1" width="100%"
		style="border-collapse: collapse" cellpadding="8">
		<tr>
			<td>S.No</td>
			<td>Name</td>
			<td>Department</td>
			<td>Designation</td>
			<td>Pending Task</td>
			<td>Signature</td>
		</tr>
      <?php
    foreach ($team->each() as $key => $teams) {

        ?>
      <tr>
			<td><?php echo ++$key; ?></td>
			<td><?php echo $teams->user->full_name; ?></td>
			<td><?php echo $teams->user->department; ?></td>
			<td><?php echo isset($teams->user->employee->designation) ? $teams->user->employee->designation : '' ?></td>
			<td><?php echo $teams->user->getPendingTasks()->count(); ?></td>
			<td></td>
		</tr>
      <?php
    }
    ?>
   </table> <br />

</font>