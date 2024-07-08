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
 * @var app\models\search\Department $searchModel
 */

?>
<?php Pjax::begin(['id'=>'department-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'department-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
        ],
        'columns' => [
            'id',
            'title',
            'email:email',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'parent_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('parent_id');
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'users',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getUsers()->count();
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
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
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'expense',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getExpense();
                },
                'visible' => User::isAdmin()
            ],
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
