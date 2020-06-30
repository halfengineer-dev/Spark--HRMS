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
	<h2>Execution Plan</h2>
	<p>
		<b><?php
use app\modules\pms\models\Milestone;

echo $project->title;
?></b>
	</p>
	<p>
		<b>ProMIS Link: http://192.168.10.33/project/<?php echo $project->id;?>/<?php echo $project->title;?></b>
	</p>
	<p>
		<b>Purpose of the application: <br></b> In accordance with the given
		proposal, we need to deliver an android mobile application that
		combines video and live streaming functionality with ecommerce
		capabilities. It will be a market place where user can
		record/livestream videos for the products they wish to sell.
	</p> <span><b>Roles in the application:</b></span>
	<ul style="margin-top: 0">
		<li><b>User :</b>User can buy and sell products. Seller can
			record/livestream videos for the products they wish to sell. Products
			will be listed below the video along with their details. The buyer
			can view the videos and related product listing. They can simply
			order and pay for them.</li>
		<li><b>Admin :</b>Admin will be able to manage users and all the other
			components of the platform.</li>
	</ul> <span><b>Technology to be used :</b></span>
		
	<?php
foreach ($platforms->each() as $platform) {

    ?>
  <ul style="margin-top: 0">
		<li><?php
    echo $platform->type->title;
    ?></li>
	</ul>
	<?php
}
?>
    <p>
		<b>Risk Factor:</b> There are multiple third party APIs like product
		delivery, live streaming, beauty filter and Rapyd payment gateway.
	</p>
	<p>
		<b>Reusability:</b> As per discussion with team leads, there is no
		reusability for this project.
	</p> <b><?php //if($data['milestones){?>Milestone Terms:</b>
   <?php if($milestones){?>
   <div class="table-responsive">
		<table border="1" class="table-plan" width="100%">
			<tbody>
				<tr>
					<td>S.No</td>
					<td>Deliverable</td>
					<td>Description</td>
					<td>Estimated Time</td>
					<td>End Date</td>
					<td>State</td>
					<td>Amount</td>
				</tr>
            <?php
    foreach ($milestones as $key => $milestone) {
        ?>
            <tr>
					<td><?php
        echo ++ $key;
        ?>
               </td>
					<td><?php
        echo $milestone->title;
        ?>
        
            </td>
					</td>
					<td><?php
        echo $milestone->description;
        ?>
               </td>
					<td><?php
        echo $milestone->estimated_time;
        ?>
               </td>

					<td><?php
        echo $milestone->planned_end_date;
        ?>
               </td>

					<td><?php
        echo $milestone->getStateBadge();
        ?>
               </td>

					<td class="centertxt"><?php
        echo $milestone->currency->symbol . $milestone->amount;
        ?>
               </td>
				</tr>
            <?php }?>
            <tr>
					<td colspan="6">Total</td>
					<td><?php  echo Milestone::totalAmount($project->id);?>
               </td>

        	</tr>
			</tbody>
		</table>
      <?php }?> 
   </div>

	<p>
		<b>Total working hours-  <?php echo $project->total_time;?></b> hours
		<br /> <br /> <b>Team Member’s Signatures:</b>
	</p>

	<table width="100%" border="1" class="table-plan">
		<tr>

			<td width="30%">Name</td>
			<td width="15%">Department</td>
			<td width="20%">Signature</td>
		</tr>
			<?php
foreach ($team->each() as $teams) {

    ?>
			          <tr>

			<td><?php echo $teams->user->full_name; ?></td>
			<td><?php echo $teams->user->department; ?></td>
			<td></td>
		</tr>
			<?php
}
?>
</table> <br />
	<p>
		- Rajat has done the knowledge transfer with business team.<br> -
		Meeting with the team has been done and starting this project.<br /> -
		Rajat has taken the initial call with the client to clarify doubts.
	</p>
	<p>
		<b>Reviewed and executed by Gagan Gupta</b>
	</p>
</font>

