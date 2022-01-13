<?php
use app\modules\pms\models\ProjectStatus;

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
			<th>Developer</th>
			<th>Status</th>

		</tr>
	</thead>
	<tbody>

			<?php
foreach ($query->each() as $status) {
    ?>
			<tr>
			<td><?php echo $status->createdBy?></td>
			<td><?php echo $status->work_done;?></td>
			<td><?php echo $status->work_pending;?></td>

		</tr>
  			<?php } ?>

						
		</tbody>
</table>


