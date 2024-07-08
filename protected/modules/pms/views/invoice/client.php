<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Invoice */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
use app\components\grid\TGridView;
use app\modules\pms\models\Invoice;
use yii\widgets\Pjax;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Invoices'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">

	<div class="card">

		<div class="card-body">
			<div class="content-section">

<?php Pjax::begin(['id'=>'invoice-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    
    <?php

    echo TGridView::widget([
        'id' => 'invoice-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [

                'attribute' => 'amount',
                'format' => 'raw',
                'footer' => Invoice::getTotalAmount($dataProvider->query)
            ],
            'transaction',

            'invoiced_on:date',
            'paid_on:datetime',
            [
                'attribute' => 'transaction_type_id',
                'filter' => isset($searchModel) ? $searchModel->getTransactionTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getTransactionType();
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],

            'company',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>