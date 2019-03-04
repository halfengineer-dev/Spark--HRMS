<?php
use app\components\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\ProgressBar;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Project $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_project-grid"])?>
<?php Pjax::begin(['id'=>'project-pjax-grid']); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'project-grid-view',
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
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('client_id');
                }
            ],
            /* 'is_public',*/
            /* 'is_archived:boolean',*/
            /* 'planned_start_date:date',*/
             'planned_end_date:date',
            /* 'actual_start_date:datetime',*/
            /* 'actual_end_date:datetime',*/
            /* 'conclusion:html',*/
            /* [
				'attribute' => 'type_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('type_id');  },
				],*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            [
                'attribute' => 'progress_id',
                'format' => 'raw',
                'value' => function ($model) {
                    return ProgressBar::widget([
                        'clientOptions' => [
                            'value' => $model->progress_id
                        ]
                    ]);
                }
            ],
            /* 'avg_rate',*/
            /* 'total_time:datetime',*/
            /* 'lead_id',*/
            /* 'old_project_id',*/
            'created_on:datetime',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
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
<script> 
$('#bulk_delete_project-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#project-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['project/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#project-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

