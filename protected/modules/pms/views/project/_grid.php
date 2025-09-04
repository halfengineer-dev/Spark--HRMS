<?php
use app\components\grid\TGridView;
use app\models\User;
use app\components\TProgress;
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
                    $platforms = $data->getProjectPlatformsListArray();
                    $count = count($platforms);

                    if ($count < 3) {
                        return implode('<br>', $platforms);
                    }

                    $id = 'platform-list-' . $data->id;
                    $firstPlatform = $platforms[0];
                    $fullList = implode('<br>', $platforms);

                    $html = "<span id='{$id}-preview'>{$firstPlatform}... <a href='#' onclick='event.preventDefault(); document.getElementById(\"{$id}-preview\").style.display=\"none\"; document.getElementById(\"{$id}-full\").style.display=\"inline\";'>Read more</a></span>";
                    $html .= "<span id='{$id}-full' style='display:none;'>{$fullList} <a href='#' onclick='event.preventDefault(); document.getElementById(\"{$id}-full\").style.display=\"none\"; document.getElementById(\"{$id}-preview\").style.display=\"inline\";'>Read less</a></span>";

                    return $html;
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

                return TProgress::widget([
                        'percent' => $model->progress,
                        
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
            [
                'class' => 'app\components\grid\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : ((User::hasRole("Project Coordinator") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
