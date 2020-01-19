<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\Order */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Orders'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="order-view card-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
         </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'order-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'detail',
            [
                'attribute' => 'inventory_item_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('inventory_item_id')
            ],
            [
                'attribute' => 'vendor_id',
                'value' => $model->getVendor()
            ],
            'quantity',
            'expected_date:date',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
           /*  [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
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
	<div class="card">
		<div class="card-body">
			<div class="order-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class="card">
<div class="card-body">
<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
</div>
</div>
