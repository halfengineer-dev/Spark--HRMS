<?php

use app\modules\pms\models\Invoice;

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
			<th>Invoice</th>
			<th>Project</th>
			<th>Status</th>
			<th>Currency</th>
			<th>Amount</th>
			<th>Transaction</th>
			<th>type</th>
		</tr>
	</thead>
	<tbody>

			<?php
  foreach ($query->each() as $invoice) {
    ?>
			<tr>
					<td><?php echo $invoice->linkify(); ?></td>
					<td><?php echo $invoice->project->linkify(); ?></td>
					<td><?php echo $invoice->getState();?></td>
					<td><?php echo $invoice->currency;?></td>
				    <td><?php echo $invoice->amount;?></td>
				    <td><?php echo $invoice->transaction;?></td>
				    <td><?php echo $invoice->getType();?></td>
				</tr>
  			<?php } ?>

						
		</tbody>
</table>



Total : <?php  echo Invoice::getTotalAmount($query) ?>
