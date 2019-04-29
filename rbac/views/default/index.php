<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\rbac\models\Rule;
use app\models\UserRole;
?>

<div class="wrapper">
	<div class="panel">
		<div class="panel-body">
<?php

echo TDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/rule/index'
            ]),
            
            'data' => 0,
            'header' => 'Rules'
        ],
        [
            'url' => Url::toRoute([
                '/user-role/index'
            ]),
            
            'data' => 0,
            'header' => 'Roles'
        ],
        [
            'url' => Url::toRoute([
                '/department/index'
            ]),
            
            'data' => 0,
            'header' => 'Departments'
        ]
    ]
]);
?>
</div>
	</div>

	<div class="panel">

		<div class="panel-body">
			<div class="panel-heading">
				<span class="tools pull-right"> </span>
			</div>

			<div class="col-md-6">
<?php

$data = Rule::monthly();
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        
        'title' => [
            'text' => 'Monthly  '
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($data)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'Count'
            ]
        ],
        'series' => [
            [
                'name' => 'Rules',
                'data' => array_values($data)
            ]
        
        ]
    ]
]);
?>
	</div>

			<div class="col-md-6">
<?php
$data = UserRole::monthly();

echo Highcharts::widget([
    'scripts' => [
        'highcharts-3d',
        'modules/exporting'
    ],
    
    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        'chart' => [
            'plotBackgroundColor' => null,
            'plotBorderWidth' => null,
            'plotShadow' => false,
            'type' => 'pie'
        ],
        'title' => [
            'text' => 'Statistics'
        ],
        'tooltip' => [
            'valueSuffix' => ''
        ],
        'plotOptions' => [
            'pie' => [
                'allowPointSelect' => true,
                'cursor' => 'pointer',
                'dataLabels' => [
                    'enabled' => true
                ],
                // 'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                'showInLegend' => true
            ]
        ],
        
        'htmlOptions' => [
            'style' => 'min-width: 100%; height: 400px; margin: 0 auto'
        ],
        'series' => [
            [
                'name' => 'Total Count',
                'colorByPoint' => true,
                
                'data' => [
                    
                    [
                        'name' => 'Roles',
                        'color' => '#0096ff',
                        'y' => $data,
                        'selected' => true
                    ]
                ]
            ]
        ]
    ]
]);
?>
					
			</div>
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
<?php

$searchModel = new \app\modules\rbac\models\search\Rule();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
// $dataProvider->pagination->pageSize = 5;

echo $this->render('/rule/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>

	</div>

	</div>
</div>