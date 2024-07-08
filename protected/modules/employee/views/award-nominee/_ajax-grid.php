<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\AwardNominee $searchModel
 */

?>
<?php Pjax::begin(['id'=>'award-nominee-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'award-nominee-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'event_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getEventOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('event_id');
                }
            ],
            [
                'attribute' => 'award_type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getAwardTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('award_type_id');
                }
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
            'attendance',
            'review_rating',
            [
                'attribute' => 'overall_rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->overall_rating;
                },
                'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
            ],
            [
                'attribute' => 'recommended_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('recommended_by_id');
                }
            ],
            /* 'remark:html',*/
            /* 'created_on:datetime',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                },
                'visible' => User::hasDepartment('HR')
            ],

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

