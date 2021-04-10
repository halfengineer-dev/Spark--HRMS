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
 * @var app\modules\pms\models\search\Project $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_project-grid"])?>
<?php Pjax::begin(['id'=>'project-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            'title',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                'value' => function ($data) {
                    return $data->getProjectPlatformsList();
                }
            ],
            'created_on:datetime',
            'planned_end_date:date',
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

                    return Progress::widget([
                        'percent' => $model->progress,
                        'barOptions' => [
                            'class' => $model->getProgressContext()
                        ]
                    ]);
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : ((User::hasRole("Project Coordinator") ? "{view} {update}" : "{view}")),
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
