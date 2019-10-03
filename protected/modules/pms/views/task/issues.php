<?php
use app\components\TGridView;
use app\models\User;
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
					<li>
					<?php
    if (! empty($menu))
        echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
    ?>
</li>


				</ul>
			</div>
		</div>
		<div class="col-sm-12">
<?php Pjax::begin(['id'=>'issue-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'issue-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            /* 'description:html',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],*/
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
                'template' =>  User::isAdmin() ? "{view} {update}{delete}" : ((User::hasRole("Manager") ? "{view} {update}": "{view}")) ,
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
	</div>
</div>