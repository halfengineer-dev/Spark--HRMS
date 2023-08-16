<?php

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\User $searchModel
 */
?>
<style>
.table {
	border-collapse: collapse;
	border-spacing: 0;
}

.table tr td, .table tr th {
	padding: 10px;
}

.table tr th {
	white-space: no-wrap;
}

.less {
	background-color: #f2dede;
	color: #a94442;
}
</style>

<tr>
	<td style="padding: 20px 40px;">
		<table width="100%" class="table" style="margin-top: 20px;" border="1">
			<thead>
				<tr>
					<th>S.No.</th>
					<th>Full Name</th>
					<th>Tasks/TR Estimated Time</th>
					<th>Tasks/TR Time</th>
					<th>Status Time</th>
					<th>Details</th>
				</tr>

			</thead>
			<tbody>
	<?php
$totalWorkTime = 0;
$totalEstimatedTime = 0;
$totalTime = 0;
foreach ($query->each() as $key => $user) {
    $estimatedTime = $user->getTotalEstimatedTime($date);
    $actualTime = $user->getTotalActualTime($date);
    $workTime = $user->getPmsProjectStatusTimeByDate($date);
    $totalWorkTime = $totalWorkTime + $workTime;
    $totalEstimatedTime = $totalEstimatedTime + $estimatedTime;
    $totalTime = $totalTime + $actualTime;

    ?>
			<tr>
					<td><?php echo ($key+1) ?></td>
					<td><?php echo $user->linkify(null, true) . ' [' . $user->getIsPresent(false,$date) . ']'; ?></td>
					<td><?php echo Yii::$app->formatter->asHours($estimatedTime);?></td>
					<td><?php echo Yii::$app->formatter->asHours($actualTime);?></td>
					<td><?php echo Yii::$app->formatter->asHours($workTime);?></td>
					<td></td>
				</tr>
  			<?php
}
?>
			   <tr>
					<td></td>
					<td><b> Total </b></td>
					<td><b><?php echo Yii::$app->formatter->asHours($totalEstimatedTime);?></b></td>
					<td><b><?php echo Yii::$app->formatter->asHours($totalTime);?></b></td>
					<td><b><?php echo Yii::$app->formatter->asHours($totalWorkTime);?></b></td>
					<td></td>
				</tr>
			</tbody>
		</table>
	</td>
</tr>

<?php if($pendingStatus){?>
<tr>
	<td style="padding: 20px 40px;">
		<table width="100%" class="table" style="margin-top: 20px;" border="1">
			<thead>
				<tr>
					<th>S.No.</th>
					<th>Project Status</th>
				</tr>
			</thead>
			<tbody>
	<?php

    foreach ($pendingStatus->each() as $key => $status) {
        ?>
			<tr>
					<td><?php echo ($key+1) ?></td>
					<td><?php echo $status->linkify(null, true); ?></td>
				</tr>
  			<?php
    }
    ?>
			</tbody>
		</table>
	</td>
</tr>
<?php }?>
