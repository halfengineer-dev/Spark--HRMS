<?php
/* @var $this yii\web\View */
?>
<?php $date = date("Y-m-d");?>
<tr>
	<td style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">Hello</h3>
		<p style="text-align: left;">
			This is warning for longer break in Attendance Report of Day - <b><?php echo $date; ?></b>.
		</p>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet">
			<thead>
				<tr>
					<th>Event</th>
					<th>User</th>
					<th>Event Type</th>
					<th>Gate</th>
					<th>Event Time</th>
					<th>Event Difference</th>
				</tr>
			</thead>
			<tbody>
            <?php
            $total_diff = 0;
            foreach ($events as $event) {
                ?>
            <tr>
					<td><?php echo $event->linkify($event->id,true); ?></td>
					<td><?php echo $event->user->linkify(null,true); ?></td>
					<td><?php echo $event->getType(); ?></td>
					<td><?php echo $event->machineEvent; ?></td>
					<td><?php echo date('H:i a',strtotime($event->time)); ?></td>
					<td><?php echo $event->getEventDifference() ?></td>
				</tr>
				
				<?php $total_diff += $event->getEventDifference(true)?>
            <?php } ?>
            <tr>
					<td colspan='5'>Total time taken:</td>
					<td><?php echo  \Yii::$app->formatter->asHours($total_diff) ?></td>
				</tr>

			</tbody>
		</table>
	</td>
</tr>

