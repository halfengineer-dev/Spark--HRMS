<?php
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\User $searchModel
 */
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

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
<?php echo Yii::t('app','Pending Goals');?>
</h3>
		</div>

	</div>
	<div class="card ">
		<div class="card-body">
			<div class="content-section">
	
<?php  Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false .(isset($tab)?$tab:""),'id' => 'user-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'goal-grid-view' . (isset($tab) ? $tab : ""),
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'full_name',
            'email:email',

            [
                'attribute' => 'role_id',
                'filter' => isset($searchModel) ? $searchModel->getRoleOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('role_id');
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
                'header' => '<a>Department</a>',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],

            'created_on:datetime',

            [
                'attribute' => 'reviewCount',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getReviewGoals()->count();
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => "{profile}{add}",
                'buttons' => [
                    'profile' => function ($url, $model, $key) {
                        return Html::a("<span class='fa fa-user' title='profile'></span> ", Url::toRoute([
                            '/user/view',
                            'id' => $model->id
                        ]), [
                            'class' => 'btn btn-warning'
                        ]);
                    },
                    'add' => function ($url, $model, $key) {
                        return Html::a("<span class='fa fa-plus' title='add'></span> ", Url::toRoute([
                            '/review/goal/add',
                            'id' => $model->id
                        ]), [
                            'class' => 'btn btn-info'
                        ]);
                    }
                ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>

