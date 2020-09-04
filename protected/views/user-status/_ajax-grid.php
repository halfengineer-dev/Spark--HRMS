<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\UserStatus $searchModel
 */
?>
<div class="card">
	<div class="card-body position-relative">
		<div class="row mr0">
			<div class="col-md-12">
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);

if (User::hasDepartment('HR') || User::isAdmin()) {
    echo Html::a('Approve All', Url::toRoute([
        'user-status/verify-status',
        'id' => Yii::$app->request->get('id')
    ]), [
        'class' => 'btn btn-primary'
    ]);
}
?>
<?php Pjax::begin(['id'=>'user-status-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'user-status-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'date:date',
            /* 'work_done:html',*/
             'work_pending:html',
            'workTime',
            /* 'extra_work:html',*/
            'extraTime',
            'finalTime',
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
                'header' => "User",
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'header' => '<a>Attendance</a>',
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    $record = $data->createdBy->getUserAttendance($data->date);
                    return $record ? $record->getStateBadge() : 'Not Marked yet';
                }
            ],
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