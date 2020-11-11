<?php
use app\components\grid\TGridView;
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
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_task-grid"])?>
<?php Pjax::begin(['id'=>'task-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    $searchModel = new \app\modules\pms\models\search\Task();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    $dataProvider->query->andWhere([
        't.state_id' => Task::STATE_UNDERREVIEW,
        't.project_id' => $model->project_id
    ]);

    echo TGridView::widget([
        'id' => 'task-grid-view',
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
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id' , true);
                }
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->platform;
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
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id' , true);
                }
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            'EstimatedTime',
            'ActualTime',
            'created_on:datetime',

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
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

