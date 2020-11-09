<?php
use app\models\search\UserStatus as UserStatusSearch;
?>


			<h4 class="text-center" align="center">
				<strong><u>Review Summary</u></strong>
			</h4>
		
		<div class="clearfix"></div>
		<table width="100%" border="1" cellspacing="0" cellpadding="10"
			class="table-bordered" style="border-collapse: collapse;"
			bordercolor="#999">
			<tr>
				<td width="25%"><strong>Review Period</strong></td>
				<td width="25%"><?php if(!empty($goal)){ echo $goal->start_date ." to ".$goal->end_date; }?></td>
				<td width="25%"><strong> Date </strong></td>
				<td width="25%"><?php  echo date('Y-m-d'); ?></td>
			</tr>
			<tr>
				<td width="25%"><strong>Name </strong></td>
				<td width="25%"><?php if(!empty($goal->user)){ echo $goal->user->full_name;}?></td>
				<td width="25%"><strong> Employee ID </strong></td>
				<td width="25%"><?php if(!empty($goal->user->profile)){echo $goal->user->profile->emp_code; }?></td>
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
		<div>
			<div class="">

				<table width="100%" cellpadding="10px" cellspacing="0" border="1"
					bordercolor="#999" style="border-collapse: collapse;">
					<tr>
						<td width="25%"><b> Approved Leave </b></td>
						<td width="25%"><?php if(!empty($review_data)){ echo $review_data['approved_leaves']; }?></td>
						<td width="25%"><b> Completed Task </b></td>
						<td width="25%"><?php if(!empty($review_data)){ echo $review_data['completed_tasks']; }?></td>

					</tr>
					<tr>
						<td><b> Unapproved Leave </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['unapproved_leaves']; }?></td>
						<td><b> Completed Projects </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['completed_projects']; }?></td>
					</tr>
					<tr>

						<td><b> Status Not Sent </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['not_sent_status']; }?></td>
						<td><b> Completed Tickets </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['completed_tickets']; }?></td>
					</tr>
					<tr>
						<td><b> Working Days </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['attendance']; }?></td>
						<td><b>Completed Test Request </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['completed_test_requests']; }?></td>
					</tr>
				</table>

				<br>
				<table width="100%" border="1" cellspacing="0" cellpadding="10"
					class="table-bordered" style="border-collapse: collapse;"
					bordercolor="#999">
					<tr>
						<td><b>Average Working Hours </b></td>
						<td><?php if(!empty($review_data)){ echo $review_data['working_hour']; }?></td>
						<td><b> Average Morning time</b></td>
						<td><?php echo $avg ?></td>
						<td><b> Experience</b></td>
						<td><?php if(!empty($goal->user->profile->joining_date)){ $duration=date_diff(date_create($goal->user->profile->joining_date),date_create(date('Y-m-d')));echo $duration->format("%Y years %M months");}else?> </td>
					</tr>
				</table>
				<br>
				<h4 class="text-center" align="center" style="margin: 5px">
					<strong><u>Feedback Details</u></strong>
				</h4>
				<table width="100%" border="1" cellspacing="0" cellpadding="10"
					class="table-bordered" style="border-collapse: collapse;"
					bordercolor="#999">
					<tr>
						<th><b> Month </b></th>
						<th><b> Skill </b></th>
						<th><b> Performance </b></th>
						<th><b> HardWork </b></th>
						<th><b> Communication </b></th>
						<th><b> Punctuality </b></th>
						<th><b> Attitude </b></th>
						<th><b> Rating</b></th>
						<th><b> Created By </b></th>
					</tr>
               <?php foreach ($feedbacks as $feedback){?>
               <tr>
						<td><?php echo $feedback->month_year ?></td>
						<td><?php echo $feedback->skill ?></td>
						<td><?php echo $feedback->performance ?></td>
						<td><?php echo $feedback->hardwork ?></td>
						<td><?php echo $feedback->communication ?></td>
						<td><?php echo $feedback->punctuality ?></td>
						<td><?php echo $feedback->attitude ?></td>
						<td><?php echo $feedback->getOverAllRate() ?></td>
						<td><?php echo $feedback->createdBy->full_name ?></td>
					</tr>
               <?php }?>
            </table>
				<br>
				<h4 class="text-center" align="center" style="margin: 5px">
					<strong><u>Other related increments Details</u></strong>
				</h4>
				<table width="100%" cellpadding="10px" cellspacing="0" border="1"
					bordercolor="#999" style="border-collapse: collapse;">
					<tr>
						<td><strong>Increment Cycle </strong></td>
						<td><?php echo $goal->getType($goal->type_id)?></td>
						<td><strong>Offered CTC</strong></td>
						<td><?php if(!empty($goal->user->profile)){ echo $goal->user->profile->currentPackage->ctc;} ?></td>
					</tr>
				</table>
				<br>
				<table width="100%" cellpadding="10px" cellspacing="0" border="1"
					bordercolor="#999" style="border-collapse: collapse;">
					<tr>
						<th><b> Increments</b></th>
						<th><b> From </b></th>
						<th><b> To </b></th>
						<th><b> Salary </b></th>
						<th><b> CTC </b></th>
					</tr>
               <?php foreach ($increment as $increments){?>
               <tr>
						<td>Increment</td>
						<td><?php echo $increments->effective_from_date; ?></td>
						<td><?php echo $increments->next_review_date; ?></td>
						<td><?php echo $increments->in_hand; ?></td>
						<td><?php echo $increments->ctc; ?></td>
					</tr>
               <?php }?>
            </table>
            
                      
            <br><br>	
            <table width="100%" cellpadding="10px" cellspacing="0" border="1"
					bordercolor="#999" style="border-collapse: collapse;">
					<tr>
						<th><b> What I Learn Today</b></th>
						<th><b> Date </b></th>
					</tr>
               <?php foreach ($status as $statuss){?>
               <tr>
						<td><?php echo $statuss->work_pending; ?></td>
						<td><?php echo $statuss->date; ?></td>
					</tr>
               <?php }?>
            </table>
            
            <br> <br> <br>
				<table width="100%">
					<tr>
						<td width="10%"><b>Signature(HR)</b></td>
						<td width="40%">___________________</td>
						<td width="10%"><b>Signature(CEO)</b></td>
						<td width="40%">___________________</td>
					</tr>
				</table>
			</div>
		</div>

