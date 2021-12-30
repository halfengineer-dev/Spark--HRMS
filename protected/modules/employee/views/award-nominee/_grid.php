<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\AwardNominee $searchModel
 */

?>

<?php Pjax::begin(['id'=>'award-nominee-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'award-nominee-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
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
            'overall_rating',
            [
                'attribute' => 'recommended_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('recommended_by_id');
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
            /* 'remark:html',*/
            /* 'created_on:datetime',*/
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>