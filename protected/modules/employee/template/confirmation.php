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
			<th>Email</th>
			<th>Designation</th>
			<th>Joining Date</th>
		</tr>
	</thead>
	<tbody>
	<?php

foreach ($users->each() as $key => $user) {

    ?>
			<tr>
			<td><?php echo ($key+1) ?></td>
			<td><?php echo $user->linkify(null, true); ?></td>
			<td><?php echo $user->email?></td>
			<td><?php echo $user->profile->designation->title?></td>
			<td><?php echo $user->profile->joining_date?></td>
		</tr>
  			<?php
}
?>
</tbody>
</table>