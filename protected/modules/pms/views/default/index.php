<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\modules\pms\models\Client;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use miloschuman\highcharts\Highcharts;
use miloschuman\highcharts\Highmaps;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>


<div class="wrapper">
	<!--state overview start-->
	<div class="panel">
		<div class="panel-body">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/pms/client/index'
            ]),

            'data' => Client::find()->count(),
            'header' => Client::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/pms/project/index'
            ]),

            'data' => Project::find()->andWhere([
                'in',
                'id',
                Team::myProjects()
            ])->count(),
            'header' => Project::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/pms/task/index'
            ]),

            'data' => Task::find()->andWhere([
                'assign_to_id' => Yii::$app->user->id
            ])
                ->andFilterWhere([
                'in',
                'state_id',
                [
                    Task::STATE_ASSIGNED,
                    Task::STATE_INPROGRESS,
                    Task::STATE_NEW,
                    Task::STATE_UNDERREVIEW,
                    Task::STATE_HOLD
                ]
            ])
                ->count(),
            'header' => Task::label(2)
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
			<div class="panel-heading">
				<span class="tools pull-right"> </span>
			</div>
			<div class="col-md-6">
<?php
$data = Project::monthly();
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
            'categories' => array_keys($data)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'Count'
            ]
        ],
        'series' => [
            [
                'name' => 'Projects',
                'data' => array_values($data)
            ]
        ]
    ]
]);
?>
	</div>
			<div class="col-md-6">
<?php

// To use Highcharts Map Collection, we must register those files separately.
// The 'depends' option ensures that the main Highmaps script gets loaded first.
$this->registerJsFile('http://code.highcharts.com/mapdata/custom/world.js', [
    'depends' => 'miloschuman\highcharts\HighchartsAsset'
]);

echo Highmaps::widget([
    'options' => [
        'title' => [
            'text' => 'Highmaps basic demo'
        ],
        'chart' => [
            'map' => 'custom/world'
        ],
        'mapNavigation' => [
            'enabled' => true,
            'buttonOptions' => [
                'verticalAlign' => 'bottom'
            ]
        ],
        'colorAxis' => [
            'min' => 0
        ],
        'series' => [
            [
                'data' => [
                    [
                        'India',
                        10
                    ]
                ],
                'joinBy' => [
                    'name',
                    'code3'
                ],
                'name' => 'Random data',
                'states' => [
                    'hover' => [
                        'color' => '#BADA55'
                    ]
                ],
                'dataLabels' => [
                    'enabled' => true,
                    'format' => '{point.name}'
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

</div>

