<?php
use app\modules\pms\models\Task;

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
<table width="100%" class="table" style="margin-top: 20px;" border="1">
	<thead>
		<tr>
			<th>S.No.</th>
			<th>Full Name</th>
			<th>Pending Tasks</th>
			<th>Pending Time</th>
			<th>Details</th>
		</tr>
	</thead>
	<tbody>
	<?php
foreach ($query->each() as $key => $user) {

    $present = $user->isPresentToday();
    if ($present == 'Leave' || $present == 'Absent') {
        continue; // Skip absent users
    }
    $queryTask = Task::getMy($user->id);
    $taskCount = $queryTask->count();
    $taskTime = $queryTask->sum('estimated_time') - $queryTask->sum('actual_time');

    ?>
			<tr>
			<td><?php echo ($key+1) ?></td>
			<td><?php echo $user->linkify(null, true) . ' [' . $present . ']'; ?></td>
			<td><?php echo $taskCount;?></td>
			<td><?php echo Yii::$app->formatter->asHours($taskTime);?></td>
			<td></td>
		</tr>
  			<?php
}
?>
</tbody>
</table>