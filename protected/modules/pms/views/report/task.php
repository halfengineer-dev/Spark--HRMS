<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use app\modules\pms\models\Task;
use miloschuman\highcharts\Highcharts;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;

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
$this->params['breadcrumbs'][] = Yii::t('app', 'Report');
;
?>
<div class="wrapper">
		<div class="card">
			<header class="card-header head-border"> <?php echo Yii::t('app','Tasks');?> </header>
			<div class="task-index card-body">

				<div class="mb-20">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET",
            'options'=>[
                'class'=>'row'
            ]
        ]);
        ?>
     	
			<div class="col-sm-4">
						<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',

                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
		
<?php TActiveForm::end(); ?>
        
</div>
<?php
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
            'categories' => array_keys($tasks)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of Tasks'
            ]
        ],
        'series' => [
            [
                'name' => 'New',
                'data' => array_values($tasks)
            ],
            [
                'name' => 'Assigned',
                'data' => array_values($assignedTasks)
            ],
            [
                'name' => 'In Progress',
                'data' => array_values($inProgressTasks)
            ],
            [
                'name' => 'UnderReview',
                'data' => array_values($inReviewTasks)
            ]
        ]
    ]
]);
?>
          <?php
        $searchModel = new \app\modules\pms\models\search\Task();

        echo Tabs::widget([
            'items' => [
                [
                    'label' => 'Assigned Tasks',
                    'content' => $this->render('_task-report', [
                        'tab' => 1,
                        'dataProvider' => new ActiveDataProvider([
                            'query' => isset($company_id) ? Task::AssignedTasks(Task::STATE_ASSIGNED, $company_id) : Task::AssignedTasks(Task::STATE_ASSIGNED),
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
                    'content' => $this->render('_task-report', [
                        'tab' => 2,
                        'dataProvider' => new ActiveDataProvider([
                            'query' => isset($company_id) ? Task::AssignedTasks(Task::STATE_INPROGRESS, $company_id) : Task::AssignedTasks(Task::STATE_INPROGRESS),
                            'pagination' => [
                                'pageSize' => 10
                            ],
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
                    'content' => $this->render('_task-report', [
                        'tab' => 3,
                        'dataProvider' => new ActiveDataProvider([
                            'query' => isset($company_id) ? Task::AssignedTasks(Task::STATE_HOLD, $company_id) : Task::AssignedTasks(Task::STATE_HOLD),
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
                    'content' => $this->render('_task-report', [
                        'tab' => 4,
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

