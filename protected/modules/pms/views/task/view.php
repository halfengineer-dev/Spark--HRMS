<?php
use app\modules\pms\widgets\TimerWidget;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="task-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
		<?php if ($model->project->state_id == Project::STATE_HOLD) {?>
			<div class="alert alert-danger"
		style="text-align: center; color: red;">
		<h3> <?php  echo Html::encode( $model->project ); ?> is ON HOLD state
	
	</div>
		<?php } ?>
	<div class=" panel ">
		<div class=" panel-body ">
		<div class="col-sm-6">
		
		<?php 
if ($model->conclusion != null) {
    ?>
								<p>
							<strong>CONCLUSION : </strong> <?php echo $model->conclusion; ?> </p>
						<hr />
						<?php }?>
						
<?php  echo $model->description;?>

						</div>
		
		<div class="col-sm-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'task-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-striped table-bordered detail-view'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id')
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],

            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'value' => $model->platform
            ],
            'test_request_id',
            'duplicate_id',
           // 'conclusion',
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' =>$model->getPriority('priority_id')
            ],
            'start_date:datetime',
            'end_date:datetime',
            [
                'attribute' => 'estimated_time',
                'value' => Task::convert_seconds($model->estimated_time)
            ],
            [
                'attribute' => 'actual_time',
                'value' => ($model->actual_time != 0) ?Task::convert_seconds($model->actual_time):""
            ],
            'created_on:datetime',
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>

<div class="col-sm-12">

<?php if($model->state_id == Task::STATE_NEW || $model->state_id == Task::STATE_ASSIGNED || $model->state_id == Task::STATE_INPROGRESS) {?>
				 <?php
	
    // if (Yii::$app->user->id == $model->assign_to_id && Yii::$app->user->model->role_id == 4) {
    echo TimerWidget::widget([
        'model' => $model,
        'model_id' => $model->id
    ]);

    // }
    ?>
			<?php } ?>	
			
</div>



		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
	</div>



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="task-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('TaskLinks', 'taskLinks', 'TaskLink', $model /* ,null,true */
);
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */
);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */
);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
