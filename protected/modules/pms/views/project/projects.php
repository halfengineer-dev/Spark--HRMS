<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
use app\components\TProgress;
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
                'header' => 'Time',
                'format' => 'raw',
                'value' => function ($data) use ($user) {
                    return $data->getUserTotalTime($user->id);
                }
            ],
            [
                'attribute' => 'progress_id',
                'format' => 'raw',
                'value' => function ($model) {

                    return TProgress::widget([
                        'percent' => $model->progress,
                        'barOptions' => [
                            'class' => $model->getProgressContext()
                        ]
                    ]);
                }
            ],
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'value' => function ($model) {
                    return TProgress::widget([
                        'percent' => $model->performance,
                        'barOptions' => [
                            'class' => $model->getContext()
                        ],
                        'label' => $model->performance
                    ]);
                }
            ],
            'planned_end_date:date'
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
