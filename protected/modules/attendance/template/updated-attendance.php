<?php
use app\modules\attendance\models\Event;

/* @var $this yii\web\View */
?>
<?php $date = date("Y-m-d", strtotime("-1 day"));?>
<tr>
	<td>
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">Hello</h3>
		<p style="text-align: left; margin-bottom: 10px;">
			Following is the Attendance Report of Day - <b><?php echo $date; ?></b>.
		</p>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>User</th>
					<th>Record In Time</th>
					<th>Event In Time</th>
					<th>Record Out Time</th>
					<th>Event Out Time</th>
				</tr>
			</thead>
			<tbody>
			<?php
foreach ($models as $attendance) {
    ?>
			<tr>

					<td><?php echo $attendance->user->full_name; ?></td>
					<td><?php echo date('Y-m-d H:i:s A',$attendance->in_time); ?></td>
					<td><?php
    $in_time = $attendance->getEvents(Event::TYPE_IN)
        ->orderBy('created_on ASC')
        ->one();
    echo date('Y-m-d H:i:s A', strtotime($in_time->date . " " . $in_time->time));
    ?></td>
					<td><?php echo date('Y-m-d H:i:s A',$attendance->out_time); ?></td>
					<td><?php
    $out_time = $attendance->getEvents(Event::TYPE_IN)
        ->orderBy('created_on ASC')
        ->one();
    echo date('Y-m-d H:i:s A', strtotime($out_time->date . " " . $out_time->time));
    ?>
				
				
				
				
				</tr>
  			<?php
}
?>
		
			
			
			
			</tbody>
		</table>
	</td>
</tr>
