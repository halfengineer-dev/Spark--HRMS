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
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'managed'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;

?>
<div class="wrapper">
	<div class="card">
		<?=  \app\components\PageHeader::widget(); ?>
	</div>
	<div class="card">
		<div class="card-body">
<?php Pjax::begin(['id'=>'task-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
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
                    'style' => "cursor:pointer;",
                    'class' => 'lesshour',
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
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getTypes();
                }
            ],
           /*  [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getMilestoneOptions() : null,
                'value' => function ($data) {
                    return isset($data->milestone) ? $data->milestone : '';
                }
            ], */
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
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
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
            'ActualTime',
            [
                'attribute' => 'planned_end_date',
                'label' => 'Planned End',
                'format' => 'datetime'
            ],
            'end_date:datetime',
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


 </div>
	</div>
</div>
