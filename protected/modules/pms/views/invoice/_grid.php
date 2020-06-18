<?php
use app\components\MassAction;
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
    <?php
    if (User::isAdmin()) {
        echo MassAction::widget([
            'url' => Url::toRoute([
                'invoice/mass'
            ]),
            'grid_id' => 'invoice-grid-view',
            'pjax_grid_id' => 'invoice-pjax-grid'
        ]);
    }
    ?>
<?php Pjax::begin(['id'=>'invoice-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'invoice-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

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
                }
            ],
            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('milestone_id');
                },
                'visible' => User::hasRankGreaterThan(9000)
            ],
            /* 'milestone_id',*/
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('client_id');
                },
                'visible' => User::hasRankGreaterThan(10000)
            ],
            /* 'company_id',*/
             'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
