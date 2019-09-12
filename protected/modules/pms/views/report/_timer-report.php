<?php
use app\components\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>
<?php Pjax::begin(['id'=>'task-pjax-grid-'.$tab]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'task-grid-view-'.$tab,
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'created_on:time',
            [
                'attribute' => 'User',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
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
                'attribute' => 'task_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('task_id');
                }
            ],
            [
                'attribute' => 'Project',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->task->project->title;
                }
                ],

        ]
    ]);
    ?>
<?php Pjax::end(); ?>


