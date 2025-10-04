<?php
use app\components\grid\TActionColumn;
use app\components\grid\TGridView;
use yii\widgets\Pjax;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\electricity\models\search\Reading $searchModel
 * @var float $totalReadings
 * @var float $totalCharges
 */
?>

<?php

Pjax::begin([
    'id' => 'reading-pjax-grid'
]);
?>

<?php

echo TGridView::widget([
    'id' => 'reading-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'exportable' => true,
    'headerRowOptions' => [
        'name' => 'Total Amount'
    ],
    'rowOptions' => function ($model, $index, $widget, $grid) {
        return [
            'data-id' => $model->id,
            'style' => "cursor:pointer;",
            'class' => 'table-danger',
            'data-url' => $model->getUrl()
        ];
    },
    'showFooter' => true,
    'footerRowOptions' => [
        'style' => 'font-weight:bold;color:#7744ff;font-size:150%'
    ],
    'columns' => [
        'id',
        'date:date',
        'time:time',
        [
            'attribute' => 'meter_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('meter_id');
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
        /* [
            'class' => 'app\components\grid\TSumColumn',
            'header' => '<a>Value</a>',
            'filter' => false,
            'value' => function ($data) {
                return $data->value;
            }
        ], */
        [
            'class' => 'app\components\grid\TSumColumn',
            'header' => '<a>Reading</a>',
            'filter' => false,
            'value' => function ($data) {
                return $data->getDailyUsage();
            }
        ],
        [
            'class' => 'app\components\grid\TSumColumn',
            'header' => '<a>Total Charges</a>',
            'filter' => false,
            'value' => function ($data) {
                return $data->value * $data->getUnitRate();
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


<?php

Pjax::end();
?>
