<?php
use app\modules\pms\models\Task;
use miloschuman\highcharts\Highcharts;
use yii\data\ActiveDataProvider;
use yii\jui\Tabs;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index">

<?=  \app\components\PageHeader::widget(); ?>

  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
								<?php
        $data = Task::monthly();
        echo Highcharts::widget([
            'options' => [
                'credits' => array(
                    'enabled' => false
                ),

                'title' => [
                    'text' => 'Tasks Report'
                ],
                'chart' => [
                    'type' => 'spline'
                ],
                'xAxis' => [
                    'categories' => array_keys($data)
                ],
                'yAxis' => [
                    'title' => [
                        'text' => 'No. of Tasks'
                    ]
                ],
                'series' => [
                    [
                        'name' => 'New',
                        'data' => array_values($data)
                    ],
                    [
                        'name' => 'Assigned',
                        'data' => array_values($data)
                    ],
                    [
                        'name' => 'In Progress',
                        'data' => array_values($data)
                    ],
                    [
                        'name' => 'UnderReview',
                        'data' => array_values($data)
                    ]
                ]
            ]
        ]);
        ?>
				<div class="content-section clearfix">
		<?php Pjax::begin(['id'=>'task-pjax-grid']); ?>
    <?php
    $searchModel = new \app\modules\pms\models\search\Task();

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Assigned Tasks',
                'content' => $this->render('/task/_report', [
                    'dataProvider' => new ActiveDataProvider([
                        'query' => Task::assignedTasks(Task::STATE_ASSIGNED),
                        'sort' => [
                            'defaultOrder' => [
                                'id' => SORT_DESC
                            ]
                        ]
                    ]),
                    'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'InProgress Tasks',
                'content' => $this->render('/task/_report', [
                    'dataProvider' => new ActiveDataProvider([
                        'query' => Task::assignedTasks(Task::STATE_INPROGRESS),
                        'sort' => [
                            'defaultOrder' => [
                                'id' => SORT_DESC
                            ]
                        ]
                    ]),
                    'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Onhold Tasks',
                'content' => $this->render('/task/_report', [
                    'dataProvider' => new ActiveDataProvider([
                        'query' => Task::assignedTasks(Task::STATE_HOLD),
                        'sort' => [
                            'defaultOrder' => [
                                'id' => SORT_DESC
                            ]
                        ]
                    ]),
                    'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Overtime Tasks',
                'content' => $this->render('/task/_report', [
                    'dataProvider' => Task::timerReport(),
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

</div>