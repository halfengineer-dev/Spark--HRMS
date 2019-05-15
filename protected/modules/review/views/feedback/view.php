<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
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
	<div class=" panel ">

		<div class="feedback-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
		<div class="row">
		<?php if( $model->data != null ) { ?>
		<div class="col-md-4">
			<?php echo $model->getFormattedContent(); ?>		
		</div>
		<?php }?>
	<div class="col-md-8">
	 <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'feedback-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'month_year',
                'value' => $model->getMonthYear()
            ],
            
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('goal_id')
            ],
            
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
            'performance',
            'skill',
            'hardwork',
            'rating', 
            [
                'attribute' => 'type',
                'value' => $model->goal->type
            ],
            'others:html',
            'training_required:html',
            'comment:html',
            [
                'attribute' => 'user_id',
                'value' => $model->goal->user->full_name
            ],
           
            [
                'attribute' => 'manager_id',
                'value' => $model->getManager()
            ],
            [
                'attribute' => 'department_id',
                'value' => $model->goal->user->department
            ],
            'department_id',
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
			<div class="feedback-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /*,null,true*/);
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
