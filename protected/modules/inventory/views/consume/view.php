<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\Consume */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Consumes'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="consume-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="col-md-6">
				<p>
					<strong> DESCRIPTION: </strong> <?php echo HtmlPurifier::process($model->description);?></p>
			</div>
			<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'consume-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'inventory_item_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('inventory_item_id')
            ],
            'quantity',
            /*'description:html',*/
            /* [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            'created_on:datetime'
        ]
    ])?>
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
			<div class="consume-panel">

<?php
$this->context->startPanel();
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
</div>
