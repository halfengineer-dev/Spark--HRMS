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
 * @var app\modules\employee\models\search\Award $searchModel
 */

?>
<?php

Pjax::begin([
    'id' => 'award-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'award-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            /* 'content:html',*/
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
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
                'attribute' => 'period_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPeriodOptions() : null,
                'value' => function ($data) {
                    return $data->getPeriod();
                }
            ],
            'amount',
            [
                'attribute' => 'event_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getEventOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('event_id');
                }
            ],
            'paid_on:datetime',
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
<?php

Pjax::end();
?>
