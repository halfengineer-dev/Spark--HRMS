<?php
use app\modules\pms\models\Task;
use yii\helpers\VarDumper;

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
	<tr><p>Work Report</p></tr>
		<tr>
			<th></th>
			<th>Completed Today</th>
			<th>Actual Time</th>
		</tr>
	</thead>
	<tbody>
	<?php

foreach ($data as $name => $values) {
    ?>
   
			<tr>
			<td><?= $name ?></td>
			<?php

foreach ($values as $key => $value) {
        ?>
			
			<td style="text-align:center"><?= $value?></td>
			
			<?php } ?>
			</tr>
  			<?php
}
?>
	
						
		</tbody>
</table>