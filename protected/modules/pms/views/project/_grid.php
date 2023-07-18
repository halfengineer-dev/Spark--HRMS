<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\bootstrap\Progress;
use yii\widgets\Pjax;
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
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => User::isAdmin(),
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'platform',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getProjectPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->getProjectPlatformsList();
                }
            ],
            [
                'header' => 'Pending Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTasks();
                }
            ],
            [
                'header' => 'Pending Hours',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTaskHours();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => 'Working Users',
                'value' => function ($data) {
                    return $data->getWorkingUsersCount();
                }
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriorityBadge();
                }
            ],
            'created_on:datetime',
            'planned_end_date:date',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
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
                        ],
                        'label' => $model->progress
                    ]);
                }
            ],
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'value' => function ($model) {
                    return Progress::widget([
                        'percent' => $model->performance,
                        'barOptions' => [
                            'class' => $model->getContext()
                        ],
                        'label' => $model->performance
                    ]);
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : ((User::hasRole("Project Coordinator") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
