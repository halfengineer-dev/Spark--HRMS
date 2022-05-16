<?php
use app\models\User;
use app\modules\workflow\widgets\UserAction;
use app\modules\comment\widgets\CommentsWidget;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'YTD'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Taxes'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<?php

$this->registerCss(".income_table tr th {
	padding: 10px;
	font-weight: 600;
}
.total-class {
	font-weight: bold;
    font-size: 17px;
    color: #7744ff;
}
.tax-class {
    font-size: 15px;
}
");
?>
<div class="wrapper">
	<div class="card">
		<div class="tax-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'tax-detail-view',
            'columns' => 2,
            'model' => $model,
            'attributes' => [
                'id',
                [
                    'attribute' => 'employee_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('employee_id')
                ],
                'taxable_amount',
                'total_tax',
                'year',
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
      </div>
	</div>
	<div class="card">
		<h4 class="text-center mt-2">Monthly Distribution (<?= $model->year ?>)</h4>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered income_table">
					<thead>
						<tr>
							<th></th>
        <?php foreach ($months as $month){?>
        <th><?php  echo $month ?></th>
        <?php }?>
        <th>Total</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th>Income (Gross)</th>
        <?php foreach ($months as $month){?>
        <td class="table-<?= $dataArray[$month]['class']?>"><?= $dataArray[$month]['gross'] ?></td>
        <?php }?>
        <th class="total-class"><?= $total['gross'] ?> </th>
						</tr>
						<tr>
							<th>Deductions</th>
        <?php foreach ($months as $month){?>
        <td class="table-<?= $dataArray[$month]['class']?>"><?= $dataArray[$month]['deductions'] ?></td>
        <?php }?>
         <th class="total-class"><?= $total['deduction'] ?> 
      </th>
						</tr>
						<tr>
							<th>In-Hand Salary</th>
							<?php foreach ($months as $month){?>
        <td class="table-<?= $dataArray[$month]['class']?>"><?= $dataArray[$month]['in_hand'] ?></td>
        <?php }?>
         <th class="total-class"><?= $total['in_hand'] ?> </th>
						</tr>
						<tr>
							<th>Investment (deductions)</th>
        <?php foreach ($months as $month){?>
        <td class="table-<?= $dataArray[$month]['class']?>"><?= $dataArray[$month]['investment'] ?></td>
        <?php }?>
         <th class="total-class"><?= $total['investment'] ?> 
      </th>
						</tr>
						<tr>
							<th>HRA Paid (deductions)</th>
        <?php foreach ($months as $month){?>
        <td class="table-<?= $dataArray[$month]['class']?>"><?= $dataArray[$month]['hra_paid'] ?></td>
        <?php }?>
         <th class="total-class"><?= $total['hra_paid'] ?> 
      </th>
						</tr>
						<tr class="tax-class">
							<th>Tax</th>
							<?php foreach ($months as $month){?>
        <td class="table-success"><?= $dataArray[$month]['tax'] ?></td>
        <?php }?>
         <th class="total-class"><?= $total['tax'] ?> </th>
						</tr>
						<tr>
					
					</tbody>
				</table>

			</div>

		</div>
	</div>

	<div class="card">
		<div class="card-body">
         <?php
        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions(),
            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="tax-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Deductions', 'investment', 'Investment', $model /* ,null,true */);
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
	<?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>
