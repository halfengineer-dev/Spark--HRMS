<?php
use app\components\grid\TGridView;
use app\models\User;
?>
 <?php
$sum = $dataProvider->query->sum('work_time');
echo TGridView::widget([
    'id' => 'timer-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'showFooter' => ($dataProvider->getCount() != 0) ? true : false,
    'footerRowOptions' => [
        'style' => 'font-weight:bold;color:#7744ff;font-size:120%'
    ],
    'columns' => [
        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
        'id',
        [
            'attribute' => 'work_time',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->workTime;
            },
            'footer' => Yii::$app->formatter->asHours($sum)
        ],
        [
            'attribute' => 'request_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('request_id');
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
        'created_on:datetime',
        'stopped_on:datetime',
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
            }
        ],

        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{view}'
        ]
    ]
]);
?>