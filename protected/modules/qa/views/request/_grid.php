 <?php
use app\components\grid\TGridView;
use app\models\User;
use yii\bootstrap\Progress;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\qa\models\search\Request $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_request-grid"])?>
<?php Pjax::begin(['id'=>'request-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'request-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'rowOptions' => function ($model, $index, $widget, $grid) {
            if (($model->isDelayed()))
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'lesshour',
                    'data-url' => $model->getUrl()
                ];
            else
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'normal',
                    'data-url' => $model->getUrl()
                ];
        },
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->title . " " . $data->getTimerStatus();
                }
                ],
            /* 'description:html',*/
            //'build_path',
            /* 'build_access:html',*/
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->platform;
                }
            ],
            [
                'attribute' => 'issues',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getIssues()->count();
                }
            ],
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
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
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
                'attribute' => 'estimated_time',
                'label' => 'Est. Time',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getEstimatedTime();
                }
                ],
            /* 'priority_id',*/
            /* 'check_date:datetime',*/
            [
                'attribute' => 'planned_end_date',
                'label' => 'Planned End',
                'format' => 'date'
            ],
            /* 'end_date:datetime',*/
             [
                'attribute' => 'result',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getResultOptions() : null,
                'value' => function ($data) {
                    return $data->getResultBadge();
                }
            ],
            /* 'update_time:datetime',*/
             [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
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
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update} {delete}" : ((User::hasRole("Manager") ? "{view} {update}" : "{view}")),
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_request-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#request-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['request/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#request-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

