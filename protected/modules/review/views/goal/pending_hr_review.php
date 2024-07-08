<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Feedback */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feedbacks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="feedback-index">
			<?=  \app\components\PageHeader::widget(['title' => 'Feedbacks']); ?>
			</div>

	</div>
	<div class="card ">
		<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">
			<?php Pjax::begin(['id'=>'feedback-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>		
		<?php

echo TGridView::widget([
    'id' => 'feedback-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [

        'id',
        'month_year:date',
        [
            'attribute' => 'goal_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('goal_id');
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
            'format' => 'raw',
            'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
            'value' => function ($data) {
                return $data->type;
            }
        ],
            
           /*  [
                'attribute' => 'manager_id',
                'value' => function ($data) {
                    return $data->getManager();
                }
            ],  */
            [
            'attribute' => 'department_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->goal->user->department;
            }
        ],
        [
            'attribute' => 'rating',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getOverallRate();
            }
        ],
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
            }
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
</div>
		</div>
	</div>
</div>

