<?php
use app\components\TDashBox;
use app\modules\review\models\Feedback;
use app\modules\review\models\Goal;
use app\modules\review\models\MonthlyFeedback;
use app\modules\review\models\My;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TBaseDashBox;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'review'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>

<div class="wrapper">
	<div class="panel">

		<div class="panel-body">
<?php
echo TBaseDashBox::widget([
    'items' => [
        
        [
            'url' => Url::toRoute([
                '/review/goal/index'
            ]),
            
            'data' => Goal::find()->count(),
            'header' => Goal::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/review/feedback/index'
            ]),
            
            'data' => Feedback::find()->count(),
            'header' => Feedback::label(2)
        ],
        
        [
            'url' => Url::toRoute([
                '/review/monthly-feedback/index'
            ]),
            
            'data' => MonthlyFeedback::find()->count(),
            'header' => MonthlyFeedback::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/review/my/index'
            ]),
            
            'data' => My::find()->count(),
            'header' => My::label(2)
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

$data = Goal::monthly();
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
                'name' => 'Goals',
                'data' => array_values($data)
            ]
        
        ]
    ]
]);
?>
	</div>



			<div class="col-md-6">
<?php
$data = Goal::monthly();
$pending = Goal::getPendingGoals()->getCount();
$completed = Goal::getCompletedGoals()->count();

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
                        'name' => 'Pending',
                        'color' => '#0084ff',
                        'y' => (int) $pending,
                        'selected' => true
                    ],
                    [
                        'name' => 'Completed',
                        'color' => '#ffa127',
                        'y' => (int) $completed,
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
$searchModel = new \app\modules\review\models\search\Goal();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->pagination->pageSize = 5;

echo $this->render('/goal/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>

</div>