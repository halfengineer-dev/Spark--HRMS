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

?>
<div class="wrapper">
	<div class="card"></div>
	<div class="card ">
		<div class="card-body">
			<div class="content-section">
	
<?php  Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id' => 'user-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'user-grid-view',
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

            'created_on:datetime'
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>

