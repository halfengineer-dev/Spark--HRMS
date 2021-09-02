<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Feedback */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feedbacks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="feedback-view">
              <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
            </div>
	</div>

	<div class="card">
		<div class="card-body">

                   <?php

                echo \app\components\TDetailView::widget([
                    'id' => 'feedback-detail-view',
                    'model' => $model,
                    'options' => [
                        'class' => 'table table-bordered'
                    ],
                    'attributes' => [
                        'id',
                        // [
                        // 'attribute' => 'month_year',
                        // 'value' => $model->getMonthYear()
                        // ],

                        [
                            'attribute' => 'goal_id',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('goal_id')
                        ],
/*
                            [
                                'attribute' => 'start_date',
                                'type' => 'date',
                                'value' => $model->goal->start_date
                            ],
                            [
                                'attribute' => 'end_date',
                                'type' => 'date',
                                'value' => $model->goal->end_date
                            ],
                            */
                            [
                            'attribute' => 'performance',
                            'format' => 'raw',
                            'value' => $model->getPerformance()
                        ],
                        [
                            'attribute' => 'skill',
                            'format' => 'raw',
                            'value' => $model->getSkills()
                        ],
                        [
                            'attribute' => 'hardwork',
                            'format' => 'raw',
                            'value' => $model->getHardwork()
                        ],
                        [
                            'attribute' => 'communication',
                            'format' => 'raw',
                            'value' => $model->getCommunication()
                        ],
                        [
                            'attribute' => 'punctuality',
                            'format' => 'raw',
                            'value' => $model->getPunctuality()
                        ],
                        [
                            'attribute' => 'manegerial_ability',
                            'format' => 'raw',
                            'value' => $model->getManegerialAbility()
                        ],
                        [
                            'attribute' => 'attitude',
                            'format' => 'raw',
                            'value' => $model->getAttitude()
                        ],
                        [
                            'attribute' => 'rating',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getOverallRate();
                            }
                        ],
                        // 'performance',
                        // 'skill',
                        // 'hardwork',

                        [
                            'attribute' => 'type',
                            'value' => $model->goal->type
                        ],

                        [
                            'attribute' => 'others',
                            'type' => 'html'
                        ],
                        [
                            'attribute' => 'comment',
                            'type' => 'html'
                        ],
                        [
                            'attribute' => 'training_required',
                            'type' => 'html'
                        ],

                        [
                            'attribute' => 'manager_id',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('manager_id')
                        ],
                        [
                            'attribute' => 'department_id',
                            'value' => $model->goal->user->department
                        ],
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('created_by_id'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan(9000)
                        ],
                        'created_on:datetime'
                    ]
                ])?>
                </div>
	</div>   
        
   

  
    <?php
    if (User::isAdmin()) {
        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);
    }

    ?>

     <?php if( User::isAdmin() || User::hasDepartment('HR')) { ?>
      <div class="card">
		<div class="card-body">
			<div class="feedback-panel">

                <?php
        $this->context->startPanel();
        $this->context->addPanel('Project Status', 'projectStatuses', 'ProjectStatus', $model, null, false);
        $this->context->addPanel('Previous Feedbacks', 'previousAll', 'Feedback', $model /* ,null,true */);
        $this->context->addPanel('User Status', 'userStatuses', 'UserStatus', $model, null, false);
        $this->context->addPanel('Attendance', 'attendanceRecordsUser', 'Record', $model, null, false);
        $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
        $this->context->endPanel();
        ?>
        </div>
		</div>
	</div>
<?php }?>
<?php echo CommentsWidget::widget(['model'=>$model]); ?>

    </div>