 <?php
use app\components\grid\TGridView;
use app\models\User;
use app\components\TProgress;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\qa\models\search\Request $searchModel
 */

?>
<?php

Pjax::begin([
    'id' => 'request-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'request-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model, $index, $widget, $grid) {
            if (($model->isDelayed()))
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'table-danger',
                    'data-url' => $model->getUrl()
                ];
            else
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'normal',
                    'data-url' => $model->getUrl()
                ];
        },
        'columns' => [
            'id',
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->title . " " . $data->getTimerStatus();
                }
            ],
            /* 'description:html',*/
            //'build_path',
            /* 'build_access:html',*/
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->platform;
                }
            ],
            [
                'attribute' => 'issues',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getIssues()->count();
                }
            ],
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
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
                'attribute' => 'estimated_time',
                'label' => 'Est. Time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getEstimatedTime();
                }
            ],
            /* 'priority_id',*/
            /* 'check_date:datetime',*/
            [
                'attribute' => 'planned_end_date',
                'label' => 'Planned End',
                'format' => 'date'
            ],
            /* 'end_date:datetime',*/
             [
                'attribute' => 'result',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getResultOptions() : null,
                'value' => function ($data) {
                    return $data->getResultBadge();
                }
            ],
            /* 'update_time:datetime',*/
             [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update} {delete}" : ((User::hasRole("Manager") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>