<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>

<tr>
	<td>
		<p style="text-align: left; margin-bottom: 10px;">
			Following is the Daily Status Report of Day - <b><?php echo $date; ?></b>.
		</p>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>User Status Not Sent By</th>
					<th>Attendence</th>
				</tr>
			</thead>
			<tbody>
			<?php
    foreach ($models as $attendence) {
    ?>
			<tr>

					<td><?php echo $attendence->user ?></td>
					<td><?php echo $attendence->getState() ?></td>
				</tr>
  			<?php } ?>
		</tbody>
		</table>
	</td>
</tr>
