<?php
use app\base\TBaseDashBox;
use app\modules\review\models\Feedback;
use app\modules\review\models\Goal;
use app\modules\review\models\MonthlyFeedback;
use app\modules\review\models\My;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TDashboard;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'review'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>

<div class="wrapper">
	<div class="card">

		<div class="card-body pb-0">
<?php
echo TBaseDashBox::widget([
    'items' => [

        [
            'url' => Url::toRoute([
                '/review/goal/active-goals'
            ]),

            'data' => Goal::getActiveGoals()->count(),
            'header' => 'Active Goals'
        ],
        [
            'url' => Url::toRoute([
                '/review/goal/pending-goals'
            ]),

            'data' => Goal::getPendingGoals()->count(),
            'header' => 'Pending Goals'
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
                '/review/my/index'
            ]),

            'data' => My::find()->count(),
            'header' => "My"
        ]
    ]
]);
?>

</div>
	</div>

	<div class="card">
		<div class="card-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="card">

		<div class="card-body">

			<div class="row">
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

$data = Feedback::monthly();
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
                'name' => 'Feedbacks',
                'data' => array_values($data)
            ]
        ]
    ]
]);
?>
			</div>
			</div>
		</div>
	</div>
	<div class="clearfix"></div>

	<div class="card">
		<div class="card-body">
<?php
echo $this->render('/goal/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>
	<div class="card">
		<div class="card-body">
 <?php
echo TDashboard::widget([
    'items' => [
        [
            'label' => 'Recent Activities',
            'url' => Url::toRoute([
                '/feed/module',
                'id' => $this->context->module->id
            ])
        ]
    ]
]);
?>
      </div>
	</div>
</div>