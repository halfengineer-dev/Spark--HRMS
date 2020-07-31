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
<table class="table" style="width: 100%; margin-top: 20px;" border="1">
	<thead>
		<tr>
			<th>Goals</th>
			<th>Start Date</th>
			<th>End Date</th>
			<th>Type</th>
			<th>State</th>
		</tr>
	</thead>
	<tbody>

			<?php
foreach ($query->each() as $review) {
    ?>
        <tr>
			<td><?php echo $review->linkify(null, true); ?></td>
			<td><?php echo $review->start_date;?></td>
			<td><?php echo $review->end_date;?></td>
			<td><?php echo $review->getType();?></td>
			<td><?php echo $review->getState();?></td>
		</tr>
  			<?php } ?>

						
		</tbody>
</table>



