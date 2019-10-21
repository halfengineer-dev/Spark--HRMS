<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\qa\models\Request;
use app\modules\qa\widgets\TimerWidget;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap\Progress;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Request */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qa'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="request-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
<div class="col-sm-6">
			<div class="row">
		<div class="col-sm-8">
				<div class="panel-heading panel-bg"><h5><strong>DESCRIPTION : </strong></h5></div>
					 <div class="panel-body">
						<?php  echo HtmlPurifier::process($model->description);?>
						</div>

		</div>
		
			</div>
			</div>
			
			<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'request-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'title',
            /* 'description:html', */
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority()
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'value' => $model->getPlatforms()
            ],
            [
                'attribute' => 'test_plan_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('test_plan_id')
            ],
            [
                'attribute' => 'result',
                'format' => 'raw',
                'value' => $model->getResultBadge()
            ],
            'build_path',
            'build_access:html',
            'start_date:date',
            'end_date:date',
            [
                'attribute' => 'actual_time',
                'format' => 'raw',
                'value' => TimerWidget::widget([
                    'model' => $model
                ])
            ],
            'check_date:datetime',
            'created_on:datetime',
            'update_time:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ]
            /*
         * [
         * 'attribute' => 'state_id',
         * 'format' => 'raw',
         * 'value' => $model->getStateBadge()
         * ],
         */
        ]
    ])?>
         <label>Progress (<?php echo $model->progress_id; ?>)</label>
                	 <?php
                echo Progress::widget([
                    'percent' => $model->progress_id,
                    'barOptions' => [
                        'class' => $model->getProgressContext()
                    ]
                ]);
                ?>
    			

			<ul class="pull-right btn-group list-inline">
				<li> <?php echo Html::a('Failed',Url::toRoute(['/qa/request/update-result','id' => $model->id, 'result' => Request::RESULT_FAIL]),['class'=>'btn btn-warning'])?>
					</li>
				<li><?php echo Html::a('Pass',Url::toRoute(['/qa/request/update-result','id' => $model->id, 'result' => Request::RESULT_PASS]),['class'=>'btn btn-warning'])?>
					</li>
			</ul>
			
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
			<div class="request-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Bugs', 'issues', 'Issue', $model);
$this->context->addPanelPage('UnderReview Tasks [' . $model->project->getUnderReview()
    ->count() . ']', $model, 'under-review');
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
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
