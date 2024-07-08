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
 * @var app\modules\qa\models\search\TestPlan $searchModel
 */

?>
<?php
Pjax::begin([
    'id' => 'test-plan-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'test-plan-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            /* 'description:html',*/
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->platform;
                }
            ],
            [
                'attribute' => 'test_case_type_id',
                'filter' => isset($searchModel) ? $searchModel->getTestCaseTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getTestCaseType();
                }
            ],
            [
                'attribute' => 'type_id',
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
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/
             'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>