<?php
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;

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
			<th>Milestone</th>
			<th>Status</th>
			<th>Currency</th>
			<th>Amount</th>
			<th>type</th>
			<th>by</th>
		</tr>
	</thead>
	<tbody>

			<?php
foreach ($query->each() as $milestone) {
    ?>
			<tr>
			<td><?php echo $milestone->linkify(null, true); ?></td>
			<td><?php echo $milestone->getState();?></td>
			<td><?php echo $milestone->currency;?></td>
			<td><?php echo $milestone->amount;?></td>
			<td><?php echo $milestone->is_extended?'Extened':'New';?></td>
			<td><?php echo $milestone->invoiceStatus;?></td>
			<td><?php echo $milestone->project->manager->linkify(null, true);?></td>
		</tr>
  			<?php } ?>

						
		</tbody>
</table>



Total : <?php  echo Milestone::getTotalAmount($query) ?>
