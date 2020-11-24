<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\review\models\search\My $searchModel
 */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goals'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Goals');
;
?>
<div class="wrapper">
	<div class="card">

		<div class="goal-index card-body">
			<h3>
<?php echo Yii::t('app','Self Feedback');?>
</h3>
		</div>
	</div>
	<div class="card ">
		<div class="card-body">
			<div class="content-section">
<?php Pjax::begin(['id'=>'my-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'my-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPerformanceOptions() : null,
                'value' => function ($data) {
                    return $data->getPerformance();
                }
            ],
            [
                'attribute' => 'workload',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getWorkLoadOptions() : null,
                'value' => function ($data) {
                return $data->getWorkLoad();
                }
                ],
            [
                'attribute' => 'training_ability',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTrainingAbilityOptions() : null,
                'value' => function ($data) {
                return $data->getTrainingAbility();
                }
                ],
            [
                'attribute' => 'attitude',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getAttitudeOptions() : null,
                'value' => function ($data) {
                    return $data->getAttitude();
                }
            ],
            [
                'attribute' => 'communication',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCommunicationOptions() : null,
                'value' => function ($data) {
                    return $data->getCommunication();
                }
            ],
            [
                'attribute' => 'punctuality',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPunctualityOptions() : null,
                'value' => function ($data) {
                    return $data->getPunctuality();
                }
            ],
            [
                'attribute' => 'manegerial_ability',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getManegerialAbilityOptions() : null,
                'value' => function ($data) {
                    return $data->getManegerialAbility();
                }
            ],
            /* 'others:html',*/
            /* 'training_required:html',*/
            /* 'data:html',*/
            /* 'new_skill:html',*/
            /* 'proactive_action:html',*/
            /* 'manager_review:html',*/
            /* 'suggestion:html',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
          /*   ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },], */
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('goal_id');
                }
            ],
            [
                'header' => 'User',
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>

