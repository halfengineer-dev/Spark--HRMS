<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\review\models\search\Feedback $searchModel
 */

?>

<?php Pjax::begin(['id'=>'feedback-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'feedback-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'month_year:date',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'visible' => User::isAdmin(),
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'visible' => User::isAdmin(),
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                return $data->type;
                }
            ],
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('goal_id');
                }
            ],
            [
                'attribute' => 'department_id',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->goal->user->department;
                }
                ],
            [
                'attribute' => 'overall_rating',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                return $data->getOverallRate();
                },
//                 'visible' => User::isAdmin()
            ],

            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }, 
                'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan(9000)
            ],
            'created_on:datetime',

            User::isAdmin() ? [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ] : [
                'class' => 'app\components\TActionColumn',
                'template' => '{view}',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

