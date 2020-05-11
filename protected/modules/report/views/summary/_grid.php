<?php
use app\components\TGridView;

?>
<div class="wrapper">
			<div class="card">
			<div class="card-body">
				<div class="table-responsive">
			
			<?php

echo TGridView::widget([
    'id' => 'export-grid-view',
    'dataProvider' => $items,
    'enableRowClick' =>false,
    'showFooter' => true,
    'footerRowOptions'=>['style'=>'font-weight:bold;color:#ff44ff;font-size:150%'],
    'columns' => [
        [
            'header' => '<a>Time</a>',
            'value' => 'time'
        ],
        [
            'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Expense (USD)</a>',
            'value' => 'expense'
        ],
        [
            'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Income (USD)</a>',
            'value' => 'income'
        ],
        [
            'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Total Invoiced (USD)</a>',
            'value' => 'gross_income'
        ],
        [
            'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>New Projects</a>',
            'value' => 'new_project'
        ],
        [
            'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Extened Projects</a>',
            'value' => 'extended_project'
        ],
        [
            //'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Projected Projects</a>',
            'value' => 'projected_projects'
        ],
        [
            //'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Projected Income</a>',
            'value' => 'projected_income'
        ],
        [
            //'class' => 'app\components\app\components\grid\TSumColumn',
            'header' => '<a>Projected Expenses</a>',
            'value' => 'projected_expenses'
        ]
    ]
]);
?>
</div>
				<div class="content-section"></div>


			</div>


		</div>
	</div>
