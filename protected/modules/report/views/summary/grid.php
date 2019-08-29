<?php
use yii\grid\GridView;

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel "></div>
		<div class="panel panel-margin">
			<div class="panel-body">
			<div class="table-responsive">
			
			<?php

echo GridView::widget([
    'id' => 'export-grid-view',
    'dataProvider' => $items,
    'columns' => [
        [
            'header' => '<a>Time</a>',
            'value' => 'time'
        ],
        [
            'header' => '<a>Expense (USD)</a>',
            'value' => 'expense'
        ],
        [
            'header' => '<a>Income (USD)</a>',
            'value' => 'income'
        ],
        [
            'header' => '<a>Total Invoiced (USD)</a>',
            'value' => 'gross_income'
        ],
        [
            'header' => '<a>New Projects</a>',
            'value' => 'new_project'
        ],
        [
            'header' => '<a>Projected Projects</a>',
            'value' => 'projected_projects'
        ],
        [
            'header' => '<a>Projected Income</a>',
            'value' => 'projected_income'
        ],
        [
            'header' => '<a>Projected Expenses</a>',
            'value' => 'projected_expenses'
        ]
    ],
]);
?>
</div>
<div class="content-section clearfix"></div>


			</div>


		</div>
	</div>
</div>
