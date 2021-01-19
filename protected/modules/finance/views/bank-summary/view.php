<?php
use app\components\grid\TGridView;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\data\ArrayDataProvider;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\BankSummary */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Finances'),
    'url' => [
        '/finance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Bank Summaries'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="bank-summary-view">
					<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'bank-summary-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'title',*/
            [
                'attribute' => 'currency_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('currency_id')
            ],
            'amount',
            'day:date',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                'attribute' => 'bank_account_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('bank_account_id')
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php
$data = json_decode($model->content, true);
if ($data) {
    $dataProvider = new ArrayDataProvider([
        'allModels' => $data['Record']
    ]);

    echo TGridView::widget([
        'id' => 'bank-summary-grid-view',
        'dataProvider' => $dataProvider,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'rowOptions' => function ($model, $index, $widget, $grid) {
            return [
                // 'data-id' => $model->id,
                'style' => "cursor:pointer;",
                'class' => $model['TYPE'] == 'CR' ? 'normal' : 'lesshour'
                // 'data-url' => $model->getUrl()
            ];
        },
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'TXNDATE',
            'REMARKS',
            'AMOUNT',
            'TYPE',
            'BALANCE'
        ]
    ]);
}
?>
</div>
	</div>
 <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>


	<div class="card">
		<div class="card-body">
			<div class="bank-summary-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	
</div>
