<?php
use app\components\useraction\UserAction;
use app\models\ProjectPlatform;
use app\modules\comment\widgets\CommentsWidget;
use app\models\User;
use app\models\Task;

/* @var $this yii\web\View */
/* @var $model app\models\Task */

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

	<div class=" panel ">
		<div class=" panel-body ">
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'task-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            // 'id',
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
            
           /*  [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'value' => $model->getPlatform()
            ],
            [
                'attribute' => 'estimated_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getMinuteToHour($data->estimated_time);
                }
            ],
            // 'actual_time:datetime',
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority()
            ],
            
            // 'test_request_id',
            // 'progress_id',
            // 'is_archived:boolean',
            [
                'attribute' => 'conclusion',
                'format' => 'raw'
            ],
            [
                'attribute' => 'start_date',
                'format' => 'raw',
                'value' => function ($data) {
                    return Yii::$app->formatter->asDate($data->start_date, 'medium');
                }
            ],
            [
                'attribute' => 'end_date',
                'format' => 'raw',
                'value' => function ($data) {
                    return Yii::$app->formatter->asDate($data->end_date, 'medium');
                }
            ],
            
            'created_on:datetime',
            'updated_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<b>Description : </b><?php  echo $model->description;?><br>
<b>Conclusion : </b><?php echo $model->conclusion?>

		<?php
		if($model->state_id == Task::STATE_ASSIGNED)
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'allowed' => $model->getAllowedStateOptions()
]);
?>

		</div>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">
			<div class="project-panel">
		
<?php

$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->endPanel();
?>
				</div>


		</div>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model,'disabled' => false]); ?>
			</div>
	</div>
</div>
