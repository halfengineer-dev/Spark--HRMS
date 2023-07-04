<?php
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;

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
					<th>Tasks Estimated Time</th>
					<th>Tasks Time</th>
					<th>Status Time</th>
					<th>Details</th>
				</tr>

			</thead>
			<tbody>
	<?php
$totalTaskEstimatedTime = 0;
$totalWorkTime = 0;
$totalTaskTime = 0;
foreach ($query->each() as $key => $user) {
    $taskEstimatedTime = $user->getTaskEstimatedTimeByDate($date);
    $taskTime = $user->getTaskTimeByDate($date);
    $workTime = $user->getPmsProjectStatusTimeByDate($date);
    $totalTaskEstimatedTime = $totalTaskEstimatedTime + $taskEstimatedTime;
    $totalTaskTime = $totalTaskTime + $taskTime;
    $totalWorkTime = $totalWorkTime + $workTime;
    ?>
			<tr>
					<td><?php echo ($key+1) ?></td>
					<td><?php echo $user->linkify(null, true) . ' [' . $user->getIsPresent(false,$date) . ']'; ?></td>
					<td><?php echo Yii::$app->formatter->asHours($taskEstimatedTime);?></td>
					<td><?php echo Yii::$app->formatter->asHours($taskTime);?></td>
					<td><?php echo Yii::$app->formatter->asHours($workTime);?></td>
					<td></td>
				</tr>
  			<?php
}
?>
			   <tr>
					<td></td>
					<td><b> Total </b></td>
					<td><b><?php echo Yii::$app->formatter->asHours($totalTaskEstimatedTime);?></b></td>
					<td><b><?php echo Yii::$app->formatter->asHours($totalTaskTime);?></b></td>
					<td><b><?php echo Yii::$app->formatter->asHours($totalWorkTime);?></b></td>
					<td></td>
				</tr>
			</tbody>
		</table>
	</td>
</tr>
