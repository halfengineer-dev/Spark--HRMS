<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Url;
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
	<div class="card">
		<div class="milestone-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="row">
		<div class="col-md-12">
		       <?php
        $actual_time = $model->getTask()->sum('actual_time');
        if ($actual_time > $model->estimated_time) {
            ?>
		       <div class="alert alert-danger"
				style="text-align: center; color: red;">
				<h3>OVERDUE</h3>
				<p>The Actual Time taken is greater than Estimated Time.</p>
			</div>
		   <?php }?>
           </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<div class="card-header">
						<h4>Description :</h4>
					</div>
					<p>	<?php  echo $model->description;?></p>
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

            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            /*'description:html',*/
            [
                'attribute' => 'amount',
                'format' => 'raw',
                'visible' => User::hasRankGreaterThan(9000),
                'value' => $model->amountCurrency
            ],

            'is_extended:boolean',
            'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:datetime',
            'actual_end_date:datetime',
            [
                'attribute' => 'estimated_time',
                'format' => 'raw',
                'value' => \Yii::$app->formatter->asHours($model->estimated_time)
            ],
            // 'title',
            [
                'label' => 'Actual Time',
                'format' => 'raw',
                'visible' => User::hasRankGreaterThan(9000),
                'value' => \Yii::$app->formatter->asHours($actual_time)
            ],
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
	</div>

		<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasRankGreaterThan(9000)
]);
?>


	<div class="card">
		<div class="card-body">
			<div class="milestone-panel">

<?php
$this->context->startPanel();
$this->context->addPanelUrl('Tasks [' . $model->getTask()
    ->count() . ']', Url::toRoute([
    '/pms/milestone/tasks',
    'id' => $model->id
]));
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Invoices', 'invoices', 'Invoice', $model);
$this->context->addPanel('Releases', 'releases', 'Release-sheet-item', $model, null, false);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
