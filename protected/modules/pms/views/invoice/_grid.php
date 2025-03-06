<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\modules\pms\models\Invoice;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Invoice $searchModel
 */

?>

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

                'attribute' => 'amountCurrency',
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
            /* 'description:html',*/
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                },
                'visible' => Yii::$app->request->isAjax
            ],
            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('milestone_id');
                },
                'visible' => User::hasRankGreaterThan(9000)
            ],/*
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('client_id');
                },
                'visible' => User::hasRankGreaterThan(10000)
            ],*/
                [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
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
