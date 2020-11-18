<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
use yii\bootstrap\Progress;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Project $searchModel
 */

?>
<?php Pjax::begin(['id'=>'project-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'summary' => false,
        'dataProvider' => $dataProvider,
        'filterModel' => false,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'label' => 'Projects',
                'value' => function ($data) {
                    return $data->id . ':' . $data->getRelatedDataLink('title');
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
                'attribute' => 'manager_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'progress_id',
                'format' => 'raw',
                'value' => function ($model) {
                
                return Progress::widget([
                    'percent' => $model->progress,
                    'barOptions' => [
                        'class' => $model->getProgressContext()
                    ]
                ]);
                }
                ],
            'planned_end_date:date'
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
