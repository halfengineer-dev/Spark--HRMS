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

<table width="100%" class="table" style="margin-top: 20px;" border="1">
	<thead>
		<tr>
			<th>Id</th>
			<td><?= $model->id?></td>


			<th>Title</th>
			<td><?= $model->title?></td>


		</tr>
		<tr>
			<th>Start Date</th>
			<td><?= date('Y-m-d',strtotime($model->start_date));?></td>


			<th>End Date</th>
			<td><?= date('Y-m-d',strtotime($model->end_date));?></td>


		</tr>
		<tr>
			<th>Primary Targets</th>
			<td><?= $model->primary_targets;?></td>
			<th>Secondary Targets</th>
			<td><?= $model->secondary_targets;?></td>
		</tr>
		<tr>
			<th>Other Targets</th>
			<td><?= $model->other_targets;?></td>


			<th>Final Rating</th>
			<td><?= ($model->final_rating != 0) ? $model->final_rating : $model->getFinalRating();?></td>
		</tr>
		<tr>
			<th>Comments</th>
			<td><?= $model->comments;?></td>
			<th>Type</th>
			<td><?= $model->getType();?></td>
		</tr>
		<tr>
			<th>Manager</th>
			<td><?= $model->manager;?></td>


			<th>User</th>
			<td><?= $model->user;?></td>


		</tr>
		<tr>
			<th>Created On</th>
			<td><?= date('Y-m-d',strtotime($model->created_on));?></td>
			<th>Created By</th>
			<td><?= $model->createdBy;?></td>
		</tr>
	</thead>

</table>

<!--body end-->
