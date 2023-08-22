
<tr>
	<td style="padding: 20px 40px;">
		<h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello Team,</h3>
		<p>Test Request List</p>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>Sr No.</th>
					<th>Request</th>
					<th>Project</th>
					<th>Bugs</th>
					<th>State</th>
					<th>AssignedTo</th>
					<th>Status</th>
					<th>Type</th>
					<th>Active Bugs</th>
				</tr>
			</thead>
			<tbody>
			
			
			<tbody>
			<?php
			if($query->count() > 0) {
foreach ($query->each() as $key => $request) {
    ?>
			<tr>
					<td><?php echo $key+1; ?></td>
					<td><?php echo $request->linkify(null, true); ?></td>
					<td><?php echo $request->project; ?></td>
					<td><?php echo $request->getIssues()->count();?></td>
					<td><?php echo $request->getState();?></td>
					<td><?php echo $request->assignTo->linkify(null, true);?></td>
					<td><?php echo $request->getResultBadge();?></td>
					<td><?php echo $request->type;?></td>
					<td><?php echo $request->getIssues()->active() ->count(); ?></td>
				</tr>
  			<?php } }else {?>
  			<tr> <td colspan="9">No pending test requests found</td></tr>
  			<?php }?>
		</tbody>
			</tbody>
		</table>
		<h2>Completed</h2>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>Sr No.</th>
					<th>Request</th>
					<th>Project</th>
					<th>Bugs</th>
					<th>State</th>
					<th>AssignedTo</th>
					<th>Status</th>
					<th>Type</th>
					<th>Active Bugs</th>
				</tr>
			</thead>
			<tbody>
			
			
			<tbody>
			<?php
			if($queryCompleted->count() > 0) {
foreach ($queryCompleted->each() as $key => $request) {
    ?>
			<tr>
					<td><?php echo $key+1; ?></td>
					<td><?php echo $request->linkify(null, true); ?></td>
					<td><?php echo $request->project; ?></td>
					<td><?php echo $request->getIssues()->count();?></td>
					<td><?php echo $request->getState();?></td>
					<td><?php echo $request->assignTo->linkify(null, true);?></td>
					<td><?php echo $request->getResultBadge();?></td>
					<td><?php echo $request->type;?></td>
					<td><?php echo $request->getIssues()->active() ->count(); ?></td>
				</tr>
  			<?php } }else{?>
  			 <tr> <td colspan="9">No completed test requests Found</td></tr>
  			 <?php }?>
		</tbody>
			</tbody>
		</table>
	</td>
</tr>

