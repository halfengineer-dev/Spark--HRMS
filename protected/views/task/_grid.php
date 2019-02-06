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
 * @var app\models\search\Task $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_task-grid"])?>
<?php Pjax::begin(['id'=>'task-pjax-grid']); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'task-grid-view',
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
            'title',
            /* 'description:html',*/
           // 'priority_id',
            /* 'progress_id',*/
             'start_date:date',
            'end_date:date',
            // 'is_archived:boolean',
            [
                'attribute' => 'estimated_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getMinuteToHour($data->estimated_time);
                }
            ],
           /*  'actual_time:datetime',
            'create_time:datetime', */
            [
                'attribute' => 'assign_to_id',
                'format' => 'html',
                'value' => function ($data) {
                    return Html::a($data->assignTo, Url::toRoute([
                        'user/view',
                        'id' => $data->assign_to_id
                    ]));
                }
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'html',
                'value' => function ($data) {
                    return $data->getPriority();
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
            /* [
				'attribute' => 'type_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('type_id');  },
				],*/
            /* [
				'attribute' => 'project_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('project_id');  },
				],*/
            /* 'platform_id',*/
            /* 'test_request_id',*/
            /* 'duplicate_id',*/
            /* 'conclusion:html',*/
            /* 'created_on:datetime',*/
            /* 'updated_on:datetime',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view}{update}{delete}',
                'visibleButtons' => [
                    'view' => function () {
                    return User::isUser();
                    },
                    'update' => function () {
                    return User::isUser();
                    },
                    'delete' => function () {
                    return User::isAdmin();
                    }
                    
                    ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_task-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#task-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['task/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#task-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

