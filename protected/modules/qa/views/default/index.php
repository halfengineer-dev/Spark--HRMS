<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TDashBox;
use app\modules\finance\models\Expense;
use app\modules\qa\models\Device;
use app\modules\qa\models\Request;
use app\modules\qa\models\Type;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TBaseDashBox;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
	<div class="panel">
		<div class="panel-body">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/qa/request/index'
            ]),
            
            'data' => Request::find()->count(),
            'header' => Request::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/qa/type/index'
            ]),
            
            'data' => Type::find()->count(),
            'header' => Type::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/qa/device/index'
            ]),
            
            'data' => Device::find()->count(),
            'header' => Device::label(2)
        ]
    ]
]);
?>

</div>
	</div>

	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="panel">

		<div class="panel-body">

			<div class="col-md-6">
						<?php
    $data = Request::monthly();
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),
            
            'title' => [
                'text' => 'Monthly Request'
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
                    'name' => 'Request',
                    'data' => array_values($data)
                ]
            
            ]
        ]
    ]);
    ?>
	</div>
			<div class="col-md-6">
			<?php
$dataTotal = Request::monthly();
$dataState = Request::monthly(Request::STATE_ASSIGNED);
?>
<?php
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
                        'name' => 'Total',
                        'color' => '#0096ff',
                        'y' => (int) $dataTotal,
                        'selected' => true
                    ],
                    [
                        'name' => 'Active',
                        'color' => '#0096ff',
                        'y' => (int) $dataState,
                        'selected' => false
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
    $searchModel = new \app\modules\qa\models\search\Request();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;
    ?>
				<?php
    
    echo $this->render('/request/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);
    
    ?>



	</div>

	</div>

</div>

