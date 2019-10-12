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
                'dashStyle' => 'Dot',
                'color' =>'blue'
            ],
            [
                'name' => 'Projected Income',
                'data' => array_values($projected_income),
                'dashStyle' => 'Dot',
                'color' =>'orange'
            ],
            [
                'name' => 'Projected Expenses',
                'data' => array_values($projected_expenses),
                'dashStyle' => 'Dot',
                'color' =>'red'
            ],
            [
                'name' => 'Projects',
                'data' => array_values($new_project),
                'color' =>'blue'
            ],

            [
                'name' => 'Total Invoiced',
                'data' => array_values($gross_income),
                'color' =>'orange'
            ],
            [
                'name' => 'Income',
                'data' => array_values($income),
                'color' =>'green'
            ],
            [
                'name' => 'Expense',
                'data' => array_values($expense),
                'color' =>'red'
            ],

        ]
    ]
]);

?>
</div>


		</div>

	</div>
</div>




