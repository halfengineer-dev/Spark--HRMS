<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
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
					<th>User ID</th>
					<th>User</th>
					<th>In Time</th>
					<th>Out Time</th>
					<th>Work Time</th>

				</tr>
			</thead>
			<tbody>
			<?php
foreach ($models as $attendance) {
    ?>
			<tr>
					<td><?php echo $attendance->user->id; ?></td>
					<td><?php echo $attendance->user->linkify(null,true) ." [ ".$attendance->user->department." ] "; ?></td>
					<td><?php echo Yii::$app->formatter->asTime($attendance->in_time) ;?></td>
					<td><?php echo Yii::$app->formatter->asTime($attendance->out_time) ;?></td>
					<td><?php echo $attendance->getTotalWorkHours(); ?></td>

				</tr>
  			<?php } ?>
		</tbody>
		</table>
	</td>
</tr>
