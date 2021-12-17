<?php
use app\components\grid\TGridView;
use app\models\User;
$sum = $dataProvider->query->sum('work_time');
echo TGridView::widget([
    'id' => 'timer-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'showFooter' => ($dataProvider->getCount() != 0) ? true : false,
    'footerRowOptions' => [
        'style' => 'font-weight:bold;color:#7744ff;font-size:120%'
    ],
    'columns' => [
        'id',
        [
            'attribute' => 'work_time',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->workTime;
            },
            'footer' => Yii::$app->formatter->asHours($sum)
        ],
        [
            'attribute' => 'Project',
            'format' => 'raw',
            'value' => function ($data) {
            return $data->task->project->linkify();
            }
        ],
        [
            'attribute' => 'task_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('task_id', true);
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
            'attribute' => 'created_on',
            'format' => 'raw',
            'filter' => \yii\jui\DatePicker::widget([
                'inline' => false,
                'clientOptions' => [
                    'autoclose' => true
                ],
                'model' => $searchModel,
                'attribute' => 'created_on',
                'options' => [
                    'id' => 'created_on',
                    'class' => 'form-control'
                ]
            ]),
            'value' => function ($data) {
                return $data->created_on;
            }
        ],
        [
            'attribute' => 'stopped_on',
            'format' => 'raw',
            'filter' => \yii\jui\DatePicker::widget([
                'inline' => false,
                'clientOptions' => [
                    'autoclose' => true
                ],
                'model' => $searchModel,
                'attribute' => 'stopped_on',
                'options' => [
                    'id' => 'stopped_on',
                    'class' => 'form-control'
                ]
            ]),
            'value' => function ($data) {
                return $data->stopped_on;
            }
        ],
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
            }
        ],

        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{view}'
        ]
    ]
]);
?>