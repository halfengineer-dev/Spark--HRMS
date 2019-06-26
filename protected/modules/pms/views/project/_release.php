<?php
use app\components\TGridView;
use app\models\User;
use yii\widgets\Pjax;
use yii\helpers\Html;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ReleaseSheet $searchModel
 */

?>


<div class="panel">
	<div class="panel-body">

		<div class="row mr0">
			<div class="col-sm-12 ">
				<br>
				<ul class="pull-right btn-group list-inline">
				<li>
<?php 
$searchModel = new \app\modules\pms\models\search\ReleaseSheet();
$dataProvider = $model->getLastReleases(true);
 echo Html::a('Add',[
    'release-sheet/add',
    'id' => $model->id
], [
    'class' => 'btn btn-md btn-primary '
]);
?>
</li>
</ul>
</div>
</div>

<div class="row mr0">
			<div class="col-sm-12 ">
<?php Pjax::begin(['id'=>'release-sheet-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'release-sheet-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            'date:date',
            [
                'attribute' => 'type_id',
            //    'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->type;
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
               // 'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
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
</div>


