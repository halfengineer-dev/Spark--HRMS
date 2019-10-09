<?php
use app\components\MassAction;
use app\components\TGridView;
use app\models\User;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>
  <?php
if (User::isAdmin()) {
    echo MassAction::widget([
        'url' => Url::toRoute([
            'task/mass'
        ]),
        'grid_id' => 'task-grid-view',
        'pjax_grid_id' => 'task-pjax-grid'
    ]);
}
?>
<?php Pjax::begin(['id'=>'task-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'task-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        
        'rowOptions' => function ($model, $index, $widget, $grid) {
            if (($model->isDelayed()))
                return [
                    'data-id' => $model->id,
                    'style' => $this->enableRowClick ? "cursor:pointer;" : '',
                    'class' => 'lesshour',
                    'data-url' => $model->getUrl()
                ];
            else
                return [
                    'data-id' => $model->id,
                    'style' => $this->enableRowClick ? "cursor:pointer;" : '',
                    'class' => 'normal',
                    'data-url' => $model->getUrl()
                ];
        },
        'columns' => [
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            'title',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->platform;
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
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            // [
            // 'attribute' => '<a>Assigned By<a>',
            // 'format' => 'raw',
            // 'value' => function ($data) {
            // return $data->getRelatedDataLink('created_by_id');
            // }
            // ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            'EstimatedTime',
            'ActualTime',
            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update} {delete}" : ((User::hasRole("Manager") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


