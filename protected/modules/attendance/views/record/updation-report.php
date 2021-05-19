<?php
use yii\helpers\Html;
use app\components\grid\TGridView;
use app\models\User;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\attendance\models\search\Record */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">
			<div class="record-index">
			<?=  \app\components\PageHeader::widget(['title' => 'Records Updated Manually']); ?>
			</div>

		</div>
		<div class="card">
			<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			<div class="card-body">
				<div class="content-section clearfix attendance-record">

		<?php

echo TGridView::widget([
    'id' => 'record-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'enableRowClick' => false,
    'rowOptions' => function ($model) {
        if ($model->isDelayed()) {
            return [
                'class' => 'lesshour'
            ];
        }
    },
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'columns' => [
        'id',
        [
            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('user_id');
            }
        ],
        [
            'attribute' => 'day',
            'format' => 'raw',
            'value' => function ($data) {
                return date("Y-m-d l", strtotime($data->day));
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
            'attribute' => 'work_type_id',
            'filter' => isset($searchModel) ? $searchModel->getWorkTypeOptions() : null,
            'value' => function ($data) {
                return $data->getWorkType();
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
            'attribute' => 'events',
            'value' => function ($data) {
                return $data->getEvents()->count();
            }
        ],
        'in_time:time',
        'out_time:time',
        [
            'attribute' => 'total_time',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getTotalWorkHours();
            }
        ],
        'is_verified:boolean',
        [
            'header' => '<a>User Status</a>',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getStatus();
            }
        ],
        'created_on:datetime', /* [ 'attribute'
						=> 'created_by_id', 'format'=>'raw', 'value' => function ($data) {
						return $data->getRelatedDataLink('created_by_id'); }, ],*/ [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{view}{update}{delete}',
            'buttons' => [
                'update' => function ($url, $model, $key) {
                    return Html::a("<span
						class='fa fa-pencil' title='Update'></span> ", $url, [
                        'class' => 'openModal btn btn-info'
                    ]);
                }
            ]
        ]
    ]
]);
?> 
				
				</div>
			</div>
		</div>
	</div>

</div>
