
<tr>
	<td style="padding: 20px 40px;">
		<h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello Team,</h3>
		<p>Delay Task Report</p>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>Project</th>
					<th>Task</th>
					<th>AssignedTo</th>
				    <th>Status</th>
				</tr>
			</thead>
			<tbody>
			
			
			<tbody>
			<?php
			foreach ($query->each() as $user) {
    ?>
			<tr>
				    <td><?php echo $user->project->title; ?></td>
					<td><?php echo $user->linkify(); ?></td>
					<td><?php echo $user->assignTo->linkify();?></td>
				    <td><?php echo $user->getState();?></td>
				</tr>
  			<?php } ?>
		</tbody>
			</tbody>
		</table>
	</td>
</tr>
