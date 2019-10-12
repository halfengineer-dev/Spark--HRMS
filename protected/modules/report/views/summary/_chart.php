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
                'name' => 'Projected Projects',
                'data' => array_values($projected_projects),
                'dashStyle' => 'Dot'
            ],
            [
                'name' => 'Projected Income',
                'data' => array_values($projected_income),
                'dashStyle' => 'Dot'
            ],
            [
                'name' => 'Projected Expenses',
                'data' => array_values($projected_expenses),
                'dashStyle' => 'Dot'
            ],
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

        ]
    ]
]);

?>
</div>


		</div>

	</div>
</div>




