<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\finance\models\search\Transaction $searchModel
 */

?>
<?php Pjax::begin(['id'=>'transaction-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'transaction-grid-view',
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
            'id',
            'title',
            'account',
            /* 'ifsc',*/
            /* 'mobile',*/
            //'model_id',
            //'model_type',
            'amount',
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'amount'
            ],
            [
                'attribute' => 'currency_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('currency_id');
                }
            ],
            [
                'attribute' => 'bank_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('bank_id');
                }
            ],
            /*'remarks',
            'response:html',*/
            /* 'transaction',*/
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
            'due_on:datetime',
            'created_on:datetime',
            'completed_on:datetime',
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

