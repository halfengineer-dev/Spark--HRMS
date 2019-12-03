
<tr>
	<td style="padding: 20px 40px;">
		<p>Delay Task Report</p>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>User</th>
					<th>Delayed Task</th>
				</tr>
			</thead>
			<tbody>
			
			
			<tbody>
			<?php
foreach ($query->each() as $user) {
    ?>
			<tr>
					<td><?php echo $user->linkify(); ?></td>
					<td><?php echo $user->getPmsTasks()->andWhere(['>','end_date',$date])->count()?></td>
				</tr>
  			<?php } ?>
		</tbody>
			</tbody>
		</table>
	</td>
</tr>
