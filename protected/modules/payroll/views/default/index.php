<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\payroll\models\Month;
use app\modules\payroll\models\Transfer;
use app\modules\payroll\models\Item;
use app\modules\payroll\models\SalarySlip;
use app\base\TBaseDashBox;
use app\modules\payroll\models\Head;
?>

<div class="wrapper">
	
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/payroll/month'
            ]),
            
            'data' => Month::findActive()->count(),
            'header' => 'Payroll'
        ],
        [
            'url' => Url::toRoute([
                '/payroll/head'
            ]),
            
            'data' => Head::findActive()->count(),
            'header' => 'Salary Head'
        ],
        [
            'url' => Url::toRoute([
                '/payroll/transfer'
            ]),
            
            'data' => Transfer::findActive()->count(),
            'header' => 'Bank Transfer'
        ],
        [
            'url' => Url::toRoute([
                '/payroll/item'
            ]),
            
            'data' => Item::findActive()->count(),
            'header' => 'Payroll items'
        ]
    ]
]);
?>



	<div class="panel">

		<div class="panel-body">

			<div class="col-md-6">
<?php

$data = Transfer::monthly(Transfer::STATE_PAID, null, 'month');
// print_r($data);exit;
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        
        'title' => [
            'text' => 'Monthly'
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
                'name' => 'Bank Transfer',
                'data' => array_values($data)
            ]
        
        ]
    ]
]);
?>
	</div>



			<div class="col-md-6">
<?php
$dataSalary = SalarySlip::monthly();
$dataSalaryPending = SalarySlip::monthly(SalarySlip::STATE_CURRENT);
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
                // 'format' => '<b>{point.name}</b>:{point.percentage:.1f} %'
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
                        'name' => 'Employees',
                        'color' => '#0096ff',
                        'y' => $data,
                        'selected' => true
                    ],
                    [
                        'name' => 'Employees',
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
$searchModel = new \app\modules\payroll\models\search\Month();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
// $dataProvider->pagination->pageSize = 5;

echo $this->render('/month/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>

</div>