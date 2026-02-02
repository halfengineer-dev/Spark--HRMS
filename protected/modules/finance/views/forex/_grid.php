<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use app\components\grid\TActionColumn;
use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\finance\models\search\Forex $searchModel
 */

?>

<?php Pjax::begin(['id'=>'forex-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'forex-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            [
                'attribute' => 'amount',
                'value' => function ($data) {
                    return Yii::$app->formatter->asCurrency($data->amount, $data->currency->name);
                },
                'format' => 'raw'
            ],
            [
                'attribute' => 'converted_amount',
                'value' => function ($data) {
                    return Yii::$app->formatter->asCurrency($data->converted_amount, $data->currency->name);
                },
                'format' => 'raw'
            ],
            'conversion_rate',
            /* [
                'attribute' => 'currency_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('currency_id');
                }
            ], */
            'deal_id',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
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
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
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
                'class' => TActionColumn::class,
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>