<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\modules\pms\models\Client;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TDashboard;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>


<div class="wrapper">
	<!--state overview start-->
	<div class="card">
		<div class="card-body pb-0">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/pms/client/index'
            ]),

            'data' => Client::findActive()->count(),
            'header' => Client::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/pms/project/index'
            ]),

            'data' => Project::getActiveQuery()->count(),
            'header' => Project::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/pms/task/pending'
            ]),

            'data' => Task::getPendingTask()->count(),
            'header' => "Pending" . Task::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/pms/task/pending'
            ]),

            'data' => Task::getPendingTaskTime(),
            'header' => "Pending" . Task::label(2) . ' Time'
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
			<div class="col-md-12">
<?php

//$projects = Project::monthly();
$tasks = Task::monthly();
$tasksTimeEstimated = Task::monthlyTime();
$tasksTimeActual = Task::monthlyTime('actual_time');

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Monthly '
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($tasks)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'Count'
            ]
        ],
        'series' => [
           /*  [
                'name' => 'Projects',
                'data' => array_values($projects)
            ], */
            [
                'name' => 'Tasks',
                'data' => array_values($tasks)
            ],

            [
                'name' => 'Estiomated Task Time',
                'data' => array_values($tasksTimeEstimated),
                'color' => 'green'
            ],
            [
                'name' => 'Actaul Task Time',
                'data' => array_values($tasksTimeActual),
                'color' => 'red'
            ]
        ]
    ]
]);
?>
	</div>
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="card">
		<div class="card-body">
<?php
$searchModel = new \app\modules\pms\models\search\Task();
$q = Yii::$app->request->queryParams;
$q['Task[assign_to_id]'] = Yii::$app->user->id;
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
// $dataProvider->pagination->pageSize = 5;
?>
<?php

echo $this->render('/task/_grid', [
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