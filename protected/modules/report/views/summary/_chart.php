<?php
use app\modules\pms\models\Project;
use miloschuman\highcharts\Highcharts;

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class="panel-body">
<?php
$data = Project::monthly();
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Balance Sheet'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($data)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'values'
            ]
        ],
        'series' => [
            [
                'name' => 'Projects',
                'data' => array_values($new_project)
            ],

            [
                'name' => 'Total Invoiced',
                'data' => array_values($gross_income)
            ],
            [
                'name' => 'Income',
                'data' => array_values($income)
            ],
            [
                'name' => 'Expense',
                'data' => array_values($expense)
            ],
            [
                'name' => 'Projected Projects',
                'data' => array_values($projected_projects)
            ],
            [
                'name' => 'Projected Income',
                'data' => array_values($projected_income)
            ],
            [
                'name' => 'Projected Expenses',
                'data' => array_values($projected_expenses)
            ]
        ]
    ]
]);

?>
</div>


		</div>

	</div>
</div>




