<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap4\Progress;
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
	<div class="row">
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
                   <?php
                echo \app\components\TDetailView::widget([
                    'id' => 'feedback-detail-view',
                    'model' => $model,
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

                        [
                            'attribute' => 'type',
                            'value' => $model->type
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
                <br>
					<h5>Comment:</h5>
                <?= $model->comment?>
                <br> <br>
					<h5>Others:</h5> 
                <?= $model->others?>
                </div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
	
				<?php
    echo \app\components\TDetailView::widget([
        'id' => 'feedback-progress-view',
        'model' => $model,
        'columns' => 1,
        'attributes' => [
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->performance * 10),
                        'label' => $data->performance,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->performance)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'skill',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->skill * 10),
                        'label' => $data->skill,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->skill)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'hardwork',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->hardwork * 10),
                        'label' => $data->hardwork,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->hardwork)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'communication',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->communication * 10),
                        'label' => $data->communication,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->communication)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'punctuality',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->punctuality * 10),
                        'label' => $data->punctuality,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->punctuality)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'manegerial_ability',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->manegerial_ability * 10),
                        'label' => $data->manegerial_ability,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->manegerial_ability)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'attitude',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->attitude * 10),
                        'label' => $data->attitude,
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->attitude)
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return Progress::widget([
                        'percent' => ($data->getOverallRate() * 10),
                        'label' => $data->getOverallRate(),
                        'barOptions' => [
                            'class' => $data->getProgressContext($data->rating)
                        ]
                    ]);
                }
            ]
        ]
    ])?>
				</div>
			</div>
		</div>
	</div>
<?php
if (User::isAdmin() || User::isManager()) {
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
        $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
        $this->context->endPanel();
        ?>
        </div>
		</div>
	</div>
<?php }?>
<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>