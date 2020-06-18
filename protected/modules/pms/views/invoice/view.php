<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Invoice */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Invoices'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="invoice-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
            <div class="row">
			<div class="col-md-6">
                <div class="card-header">
                    <h4>Description</h4>
                </div>
                <div class="card-body">
                    <?php  echo $model->description;?>
                </div>
			
			</div>

			<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'invoice-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id')
            ],
            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('milestone_id')
            ],
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('client_id')
            ],
            'invoiced_on:date',
            'paid_on:datetime',
            'amountCurrency',
            'gst',
            'transaction',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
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

			<iframe src="<?php echo $model->getUrl('preview')?>" width="90%"
				height="500px" ></iframe>
		</div>

	</div>

	<div class="card">
		<div class="card-body">
			<div class="invoice-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	
</div>
