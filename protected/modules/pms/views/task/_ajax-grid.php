<?php
use app\components\TGridView;
use app\models\User;
use app\modules\pms\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>

<div class="panel">
	<div class="panel-body">

		<div class="row mr0">
			<div class="col-sm-12 ">
				<br>
				<ul class="pull-right btn-group list-inline">
					<li><?php
    if (! empty($menu))
        echo Html::a($menu['label'], Url::toRoute([
            'add',
            'id' => $id
        ]), $menu['htmlOptions']);

    $searchModel = new \app\modules\pms\models\search\Task();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    ?></li>
					<li> <?php if (User::isManager()) echo Html::a('Close In-Review',Url::toRoute(['fix-underreview','id' => $id]),['class'=>'glyphicon glyphicon-check btn btn-success']);?>
					</li>

				</ul>
			</div>
		</div>
		<div class="col-sm-12">
<?php Pjax::begin(['id'=>'task-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'task-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            /* 'description:html',*/
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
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
                'attribute' => 'priority_id',
                'format' => 'html',
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            'EstimatedTime',
            'ActualTime',
            'end_date:date',
            [
                'header' => '<a>Timer Status</a>',
                'value' => function ($data) {
                    return ($data->getTimerStatus() != null) ? $data->getTimerStatus() : "";
                }
            ],

            'created_on:datetime',
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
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
</div>
	</div>