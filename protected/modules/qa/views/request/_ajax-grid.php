<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\qa\models\search\Request $searchModel
 */

?>
<div class="panel">
	<div class="panel-body position-relative">
		<div class="row mr0">
			<div class="col-md-12">
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
?>
</div>
		</div>
		<div class="col-sm-12">

<?php Pjax::begin(['id'=>'request-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'request-ajax-grid-view',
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
           /*  'build_path', */
            /* 'build_access:html',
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
                'attribute' => 'result',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getResultOptions() : null,
                'value' => function ($data) {
                    return $data->getResultBadge();
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->platform;
                }
            ], 
     /*        [
                'attribute' => 'test_plan_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('test_plan_id');
                }
            ], */
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            [
                'header' => '<a>Timer Status</a>',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getTimerStatus();
                }
                ],
            /* 'priority_id',*/
            /* 'progress_id',*/
            /* 'check_date:datetime',*/
            /* 'start_date:datetime',*/
             'end_date:datetime',
           
            
            /* 'update_time:datetime',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'workTime',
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