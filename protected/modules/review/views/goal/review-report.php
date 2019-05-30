<div>
	<div>
		<div>
			<h4 class="text-center" align="center">
				<strong><u>Review Summary</u></strong>


			</h4>
		</div>
		<div class="clearfix"></div>

		<table width="100%" border="1px" cellspacing="0" cellpadding="5px"
			class="table-bordered">
			<tr>
				<td width="100%" colspan="4" align="center"
					style="text-align: center; font-weight: 600;">Employee Information</td>
			</tr>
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
				<td width="25%"><?php echo $goal->createdBy->createdBy->emp_code; ?></td>
			</tr>
			<tr>
				<td width="25%"><strong> Designation</strong></td>
				<td width="25%"><?php if(!empty($goal->user)){ echo $goal->createdBy->createdBy->designation;} ?></td>
				<td width="25%"><strong> Reporting Manager </strong></td>
				<td width="25%"><?php echo $goal->getRelatedDataLink('manager_id')?></td>
			</tr>
			<tr>
				<td width="25%"><strong> Date of Joining </strong></td>

				<td width="25%"><?php echo $goal->createdBy->createdBy->joining_date; ?></td>
				<td width="25%"><strong>Department </strong></td>
				<td width="25%"><?php if(!empty($goal->user)){ echo $goal->user->department;} ?></td>
			</tr>

		</table>

		<br>
		<div>
			<div class="bg-table">
				<table width="100%" cellpadding="10px" cellspacing="0" border="0">
					<tr>
						<td class="padding_left_0">
							<table width="100%" style="border: 1px solid #999"
								cellpadding="0px" cellspacing="0" class="table-bordered">
								<tr style="border: 1px solid #999">
									<td width="60%" style="border: 1px solid #999"><b> Approved
											Leave </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['approved_leaves']; }?></td>
								</tr>
								<tr style="border: 1px solid #999">
									<td style="border: 1px solid #999" width="60%"><b> Unapproved
											Leave </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['unapproved_leaves']; }?></td>
								</tr>
								<tr style="border: 1px solid #999">
									<td style="border: 1px solid #999" width="60%"><b> Status Not
											Sent </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['not_sent_status']; }?></td>
								</tr>
								<tr style="border: 1px solid #999">
									<td style="border: 1px solid #999" width="60%"><b> Working Days
									</b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['attendance']; }?></td>
								</tr>
							</table>
						</td>
						<td class="padding_right_0">
							<table width="100%" style="border: 1px solid #999"
								cellpadding="10px" cellspacing="0" class="table-bordered">

								<tr style="border: 1px solid #999">
									<td width="40%" style="border: 1px solid #999"><b> Completed
											Task </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['completed_tasks']; }?></td>
								</tr>
								<tr style="border: 1px solid #999">
									<td style="border: 1px solid #999" width="30%"><b> Completed
											Projects </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['completed_tasks']; }?></td>
								</tr>
								<tr style="border: 1px solid #999">
									<td style="border: 1px solid #999" width="30%"><b> Completed
											Tickets </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['completed_tickets']; }?></td>

								</tr>
								<tr style="border: 1px solid #999">
									<td style="border: 1px solid #999" width="30%"><b>Completed
											Test Request </b></td>
									<td style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['completed_test_requests']; }?></td>

								</tr>
							</table>
						</td>
					</tr>
				</table>
				<br>
				<table width="100%" style="border: 1px solid #999"
					cellpadding="10px" cellspacing="0" class="table-bordered">
					<tr style="border: 1px solid #999">
						<td width="15%" style="border: 1px solid #999"><b>Average Working
								Hours </b></td>
						<td width="15%" style="border: 1px solid #999"><?php if(!empty($review_data)){ echo $review_data['working_hour']; }?> Hours</td>
						<td width="15%" style="border: 1px solid #999"><b> Average Morning
								time</b></td>
						<td width="15%" style="border: 1px solid #999"><?php echo $avg ?></td>
						<td width="15%" style="border: 1px solid #999"><b> Experience</b></td>
						<td width="20%" style="border: 1px solid #999"><?php if(!empty($goal->createdBy->createdBy->joining_date)){ $duration=date_diff(date_create($goal->createdBy->createdBy->joining_date),date_create(date('Y-m-d')));echo $duration->format("%Y years %M months");}?> </td>
					</tr>

				</table>
				<br>

				<h4 class="text-center" align="center" style="margin: 5px">
					<strong><u>Feedback Details</u></strong>
				</h4>
				<table width="100%" style="border: 1px solid #999"
					cellpadding="20px" cellspacing="0" class="table-bordered">
					<tr style="border: 1px solid #999">
						<th style="border: 1px solid #999" width="20%"><b> Month </b></th>
						<th style="border: 1px solid #999" width="15%"><b> Skill </b></th>
						<th style="border: 1px solid #999" width="15%"><b> Performance </b></th>
						<th style="border: 1px solid #999" width="15%"><b> HardWork </b></th>
						<th style="border: 1px solid #999" width="15%"><b> Workload</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Training
								Ability</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Attitude</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Communication</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Punctuality</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Manegerial
								Ability</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Rating</b></th>
						<th style="border: 1px solid #999" width="15%"><b> Created By </b></th>

					</tr>
<?php foreach ($feedbacks as $feedback){?>
					<tr style="border: 1px solid #999" height="40px">
						<td style="border: 1px solid #999" width="20%"><?php echo $feedback->month_year ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->skill ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->performance ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->hardwork ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->workload ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->training_ability ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->attitude ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->communication ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->punctuality ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->manegerial_ability ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->rating ?></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $feedback->createdBy->full_name ?></td>
					</tr>
	<?php }?>

				</table>
				<br>

				<h4 class="text-center" align="center" style="margin: 5px">
					<strong><u>Other related increments Details</u></strong>
				</h4>
				<table width="100%" style="border: 1px solid #999"
					cellpadding="20px" cellspacing="0" class="table-bordered">
					<tr>
						<td style="border: 1px solid #999" width="15%"><strong>Increment
								Cycle </strong></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $goal->getType($goal->type_id)?></td>
						<td style="border: 1px solid #999" width="15%"><strong>Offered CTC</strong></td>
						<td style="border: 1px solid #999" width="15%"><?php echo $goal->user->createdBy->packages->ctc; ?></td>

					</tr>
				</table>
				<br>

				<table width="100%" style="border: 1px solid #999"
					cellpadding="20px" cellspacing="0" class="table-bordered">
					<tr style="border: 1px solid #999">
						<th style="border: 1px solid #999" width="15%"><b> Increments </b></th>
						<th style="border: 1px solid #999" width="15%"><b> From </b></th>
						<th style="border: 1px solid #999" width="15%"><b> To </b></th>
						<th style="border: 1px solid #999" width="15%"><b> Salary </b></th>
						<th style="border: 1px solid #999" width="15%"><b> Increment CTC</b></th>
					</tr>

					<tr style="border: 1px solid #999" height="40px">
						<td style="border: 1px solid #999" width="15%">Increment</td>
						<td style="border: 1px solid #999" width="15%"></td>
						<td style="border: 1px solid #999" width="15%"></td>
						<td style="border: 1px solid #999" width="15%"></td>
						<td style="border: 1px solid #999" width="15%"></td>
					</tr>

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
	</div>

</div>
