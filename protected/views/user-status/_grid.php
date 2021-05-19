<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\UserStatus $searchModel
 */

?>
<?php Pjax::begin(['id'=>'user-status-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'user-status-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'date:date',
            /* 'work_done:html',*/
            'work_pending:html',
            'workTime',
            /* 'extra_work:html',*/
            'extraTime',
            'finalTime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'header' => '<a>Attendance</a>',
                'attribute' => 'attendance',
                'format' => 'raw',
                'value' => function ($data) {
                    $record = $data->createdBy->getUserAttendance($data->date);
                    return $record ? $record->getStateBadge() : 'Not Marked yet';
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
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],

            'created_on:datetime',

            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : "{view} {update}",
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
