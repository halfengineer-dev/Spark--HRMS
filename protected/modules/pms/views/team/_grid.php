<?php
use app\components\MassAction;
use app\components\TGridView;
use app\models\User;
use app\modules\pms\models\Task;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Team $searchModel
 */

?>
    <?php
    if (User::isAdmin()) {
        echo MassAction::widget([
            'url' => Url::toRoute([
                'team/mass'
            ]),
            'grid_id' => 'team-grid-view',
            'pjax_grid_id' => 'team-pjax-grid'
        ]);
    }
    ?>
<?php Pjax::begin(['id'=>'team-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'team-grid-view',
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#ff44ff;font-size:150%'
        ],
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],

            [
                'attribute' => 'skills',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->userSkills;
                }
            ],
            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'Total Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getTasks()
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->count();
                }
            ],

            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'Total Pending Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getPendingTasks()
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->count();
                }
            ],

            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'Pending Tasks Hours',
                'format' => 'raw',
                'value' => function ($data) {
                    return round($data->user->getPendingTasks()
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->sum('estimated_time') / 3600);
                }
            ],

            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'Completed Tasks Hours',
                'format' => 'raw',
                'value' => function ($data) {
                    return round($data->user->getTasks()
                        ->where([
                        'in',
                        'state_id',
                        [
                            Task::STATE_UNDERREVIEW
                        ]
                    ])
                        ->andWhere([
                        'project_id' => $data->project_id
                    ])
                        ->sum('estimated_time') / 3600);
                }
            ],
            [
                'attribute' => 'work_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return ($data->getWorkTime() != null) ? gmdate('H:i', $data->getWorkTime()) : "";
                }
            ],
            [
                'attribute' => 'last_work_day',
                'format' => 'date',
                'value' => function ($data) {
                    return isset($data->user->getPmsLastProjectStatus()->date) ? $data->user->getPmsLastProjectStatus()->date : '';
                }
            ],
         
            /* 'role_id',*/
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


