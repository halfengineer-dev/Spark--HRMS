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
 * @var app\modules\company\models\search\Bank $searchModel
 */

?>
<?php
Pjax::begin([
    'id' => 'bank-pjax-grid'
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'bank-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            'debit_account_no',
            /*'swift_code',
            'ifsc_code',*/
            'bank_key',
            'bank_name',
            'iban',
            // 'address',
            [
                'attribute' => 'country',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('country');
                }
            ],
            'balance',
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
            /* 'created_on:datetime',*/
             [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => User::isAdmin() ? '{view} {update} {delete}' : '{view} {delete}'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>