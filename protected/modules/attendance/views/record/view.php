<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\base\BasePageHeader;
/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Record */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="record-view panel-body">
			<?php echo BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'record-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'day:date',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('user_id')
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
//             'in_time:time',
//             'out_time:time',
            'total_working_hours',
            'is_verified:boolean',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  ?>
</div>
	</div>

	<div class="panel">

		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>


	</div>



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="record-panel">

<?php
$this->context->startPanel();
$this->context->addPanelUrl('Events', [
    'event/user-events?date='.date('Y-m-d',strtotime($model->date))."&userid=".$model->user_id
]);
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
