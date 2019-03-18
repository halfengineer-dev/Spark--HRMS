<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\training\models\search\Session;
use app\modules\training\models\Feedback;
use app\modules\training\models\Attendee;
use app\modules\training\models\Skill;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Trainings'),
    'url' => [
        '/training'
    ]
];

$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>

<div class="wrapper">
	<div class="panel">

		<div class="panel-body">
<?php
echo TDashBox::widget([
    'items' => [
        
        [
            'url' => Url::toRoute([
                '/training/session/index'
            ]),
            
            'data' => Session::find()->count(),
            'header' => Session::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/training/feedback/index'
            ]),
            
            'data' => Feedback::find()->count(),
            'header' => Feedback::label(2)
        ],
        
        [
            'url' => Url::toRoute([
                '/training/attendee/index'
            ]),
            
            'data' => Attendee::find()->count(),
            'header' => Attendee::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/training/skill/index'
            ]),
            
            'data' => Skill::find()->count(),
            'header' => Skill::label(2)
        ],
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
<?php    $data = \app\modules\training\models\Session::monthly();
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
                    'name' => 'Sessions',
                    'data' => array_values($data)
                ]
            
            ]
        ]
    ]);
    ?>
	</div>



			<div class="col-md-6">
<?php
$data = \app\modules\training\models\Session::monthly();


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
                // 'format' => '<b>{point.name}</b>:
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
                        'name' => 'Sessions',
                        'color' => '#0096ff',
                        'y' => (int) $data,
                        'selected' => true
                    ]
                ]
            ]
        ]
    ]
]);?>

			</div>
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
<?php
    $searchModel = new Session();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;

    
    echo $this->render('/session/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);
    
    ?>



	</div>

	</div>

</div>