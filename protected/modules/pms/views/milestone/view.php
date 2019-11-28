<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Milestone */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Milestones'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="milestone-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="col-md-6">
				<p>
					<strong>DESCRIPTION: </strong>
		<?php  echo $model->description;?></p>
			</div>

			<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'milestone-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'code',
            // 'title',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id',true)
            ],
            /*'description:html',*/
            [
                'attribute' => 'amount',
                'value' => $model->amountCurrency,
                'visible' => User::hasRankGreaterThan(9000)
            ],
            [
                'attribute' => 'amount',
                'format' => 'raw',
                'visible' => User::hasRankGreaterThan(10000),
                'value' => $model->amountCurrency
            ],
            'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:datetime',
            'actual_end_date:datetime',
            'is_extended:boolean',
            /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
/* [
                'attribute' => 'amount',
                'format' => 'raw',
                'value' => $model->getExchangedAmount()
            ], */
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>
		</div>
	</div>
	<div class="panel">
		<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasRankGreaterThan(9000)
]);
?>

</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="milestone-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Task', 'task', 'Task', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
	

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>

</div>
