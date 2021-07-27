<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\qa\models\search\Request $searchModel
 */

?>
 <?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], [
        'class' => 'btn btn-success mt-3'
    ], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
?>
      

<?php Pjax::begin(['id'=>'request-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'request-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->title . " " . $data->getTimerStatus();
                }
            ],
            /* 'description:html',*/
           /*  'build_path', */
            /* 'build_access:html',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],*/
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
                'attribute' => 'estimated_time',
                'label' => 'Est. Time',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getEstimatedTime();
                }
                ],
            [
                'attribute' => 'result',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getResultOptions() : null,
                'value' => function ($data) {
                    return $data->getResultBadge();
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
                'attribute' => 'issues',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getIssues()->count();
                }
            ],
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            /* 'priority_id',*/
            /* 'progress_id',*/
            /* 'check_date:datetime',*/
            /* 'start_date:datetime',*/
            [
                'attribute' => 'planned_end_date',
                'label' => 'Planned End',
                'format' => 'date'
            ],
            /* 'update_time:datetime',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'workTime',
            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

