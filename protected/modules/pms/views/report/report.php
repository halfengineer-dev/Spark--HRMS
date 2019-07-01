<?php
use miloschuman\highcharts\Highcharts;
use yii\jui\Tabs;
use app\modules\pms\models\Project;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Projects');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','Projects');?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">

<?php

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Projects Report'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($projects)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of Projects'
            ]
        ],
        'series' => [

            [
                'name' => 'New',
                'data' => array_values($projects)
            ],
            [
                'name' => 'InProgress',
                'data' => array_values($inprogressProjects)
            ],
            [
                'name' => 'Failed',
                'data' => array_values($failedProjects)
            ],
            [
                'name' => 'Completed',
                'data' => array_values($completedProjects)
            ]
        ]
    ]
]);

echo Tabs::widget([
    'items' => [
        [
            'label' => 'New Projects Created',
            'content' => $this->render('_grid', [
                'dataProvider' => Project::projectData(true),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Projects Running Late',
            'content' => $this->render('_grid', [
                'dataProvider' =>Project::projectData(false,true),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Projects Running On Time',
            
            'content' => $this->render('_grid', [
                'dataProvider' => Project::projectData(false,false,true),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Projects Failed',
            
            'content' => $this->render('_grid', [
                'dataProvider' => Project::projectData(false,false,false,true),
                'searchModel' => $searchModel
            ])
        ]
    ],
    'options' => [
        'tag' => 'div'
    ],
    'itemOptions' => [
        'tag' => 'div'
    ],
    'headerOptions' => [
        'class' => 'my-class'
    ],
    'clientOptions' => [
        'collapsible' => false
    ]
]);
?>
	
			</div>
		</div>
	</div>

</div>