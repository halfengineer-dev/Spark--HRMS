<?php
use app\modules\workflow\widgets\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\qa\widgets\TimerWidget;
use app\modules\qa\models\Request;
use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Request */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qas'),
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
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="col-sm-6">
				<p>
					<strong>DESCRIPTION : </strong>
				</p>
			<?php  echo $model->description;?>
			</div>
			<div class="col-sm-6">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'request-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            /*'description:html',*/
            'build_path',
            'build_access:html',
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
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority()
            ],
            'progress_id',
            'check_date:datetime',
            'start_date:datetime',
            'end_date:datetime',
            [
                'attribute' => 'result',
                'format' => 'raw',
                'value' => $model->getResultBadge()
            ],
            'created_on:datetime',
            'update_time:datetime',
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

    
    <ul class="pull-right btn-group list-inline">
				<li> <?php echo Html::a('Failed',Url::toRoute(['/qa/request/update-result','id' => $model->id, 'result' => Request::RESULT_FAIL]),['class'=>'btn btn-warning'])?>
					</li>
				<li><?php echo Html::a('Pass',Url::toRoute(['/qa/request/update-result','id' => $model->id, 'result' => Request::RESULT_PASS]),['class'=>'btn btn-warning'])?>
					</li>
			</ul>

 <?php
 if (Yii::$app->user->id == $model->assign_to_id) {
echo TimerWidget::widget([
    'model' => $model,
    'model_id' => $model->id
]);
 }
?>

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
$this->context->addPanelPage('Issues', $model, 'issues');
$this->context->addPanelPage('UnderReview Tasks', $model, 'under-review');
$this->context->addPanel('Timers', 'timers', 'Timer', $model);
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
