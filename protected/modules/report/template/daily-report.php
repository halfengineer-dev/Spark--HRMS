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
			<th>Full Name</th>
			<th>Details</th>
		</tr>
	</thead>
	<tbody>
	<?php
foreach ($query->each() as $user) {
    $taskCount = Task::getMy($user->id)->count();
    $taskTime = Task::getMy($user->id)->sum('estimated_time');
    if ($taskCount < 4 || $taskTime < (8 * 3600)) {

        ?>
			<tr class="<?php echo $taskTime < (8 * 3600) ? 'less' : '' ?> ">
			<td><?php echo $user->full_name .' ['.$user->department.']'; ?></td>
			<td><?php echo Task::getMyTasksFormatted($user->id);?></td>
		</tr>
  			<?php
    }
}
?>
	
						
		</tbody>
</table>