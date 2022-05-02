<?php
use app\components\MassAction;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\pms\models\Milestone;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Milestone $searchModel
 */

?>
<?php
if (User::isAdmin()) {
    echo MassAction::widget([
        'url' => Url::toRoute([
            'milestone/mass'
        ]),
        'grid_id' => 'milestone-grid-view',
        'pjax_grid_id' => 'milestone-pjax-grid'
    ]);
}
?>
<?php Pjax::begin(['id'=>'milestone-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'milestone-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
        ],
        'rowOptions' => function ($model, $index, $widget, $grid) {

            return [
                'data-id' => $model->id,
                'style' => "cursor:pointer;",
                'class' => $model->isDelayed() ? 'lesshour' : 'normal',
                'data-url' => $model->getUrl()
            ];
        },

        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            'title',
            'code',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'Total Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getTask()->count();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'Pending Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTasks()->count();
                }
            ],
            'is_extended:boolean',
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'estimated_time'
            ],
            /* 'description:html',*/
            /* 'planned_start_date:date',*/
            'planned_end_date:date',
            /* 'actual_start_date:datetime',*/
            /* 'actual_end_date:datetime',*/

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
            [

                'attribute' => 'amountCurrency',
                'format' => 'raw',
                'visible' => $searchModel->project->track_budget && User::hasRankGreaterThan(9000),
                'footer' => Milestone::getTotalAmount($dataProvider->query)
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
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>