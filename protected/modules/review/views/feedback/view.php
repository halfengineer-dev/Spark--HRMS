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

			<div class="row">

              <?php if (User::isAdmin()) {?>

                 <?php if( $model->data != null ) { ?>
                        <div class="col-md-3">
                          <?php echo $model->getFormattedContent(); ?>    
                        </div>
                 <?php
                } else {
                    ?>
                <div class="col-md-12"></div>
                <?php }} ?>
            </div>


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
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'skill',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'attitude',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'manegerial_ability',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'punctuality',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'communication',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'hardwork',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'rating',
                                'format' => 'raw',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin(),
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
                                'type' => 'html',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'comment',
                                'type' => 'html',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
                            ],
                            [
                                'attribute' => 'training_required',
                                'type' => 'html',
                                'visible' => $model->goal->user_id != Yii::$app->user->id && User::isAdmin()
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
                                'value' => $model->getRelatedDataLink('created_by_id')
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

     

      <div class="card">
		<div class="card-body">
			<div class="feedback-panel">

                <?php
                $this->context->startPanel();
                $this->context->addPanel('Project Status', 'projectStatuses', 'ProjectStatus', $model, null, false);
                $this->context->addPanel('User Status', 'userStatuses', 'UserStatus', $model, null, false);
                $this->context->addPanel('Attendance', 'attendanceRecordsUser', 'Record', $model, null, false);
                $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
                $this->context->endPanel();
                ?>
        </div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

    </div>