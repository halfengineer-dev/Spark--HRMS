<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>

<div class="card">
	<div class="card-body position-relative">
		<div class="col-sm-12">
<?php

Pjax::begin([
    'id' => 'task-pjax-ajax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'task-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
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
            [
                'attribute' => 'platform_id',
                'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return (! empty($data->platform)) ? $data->platform->title : "";
                }
            ],
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
//             [
//                 'attribute' => 'responsible_user_id',
//                 'format' => 'raw',
//                 'value' => function ($data) {
//                     return $data->getRelatedDataLink('responsible_user_id');
//                 }
//             ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'attribute' => 'files',
                'filter' => isset($searchModel) ? $searchModel->getCommits() : null,
                'value' => function ($data) {
                    return $data->getFiles()->count();
                }
            ],
            [
                'attribute' => 'commits',
                'filter' => isset($searchModel) ? $searchModel->getCommits() : null,
                'value' => function ($data) {
                    return $data->getCommits()->count();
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
                'attribute' => 'priority_id',
                'format' => 'html',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getMilestoneOptions() : null,
                'value' => function ($data) {
                    return isset($data->milestone) ? $data->milestone : '';
                }
            ],
            /* 'description:html',*/
             [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                },
                'visible' => empty($menu)
            ],
            [
                'attribute' => 'estimated_time',
                'label' => 'Est. Time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getEstimatedTime();
                }
            ],
            'actualTime',
            [
                'attribute' => 'planned_end_date',
                'label' => 'Planned End',
                'format' => 'date'
            ],
            'end_date:datetime',
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : ((User::hasRole("Manager") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>

<?php

Pjax::end();
?>
</div>
	</div>
</div>