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
 * @var app\modules\review\models\search\Feedback $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_feedback-grid"])?>
<?php Pjax::begin(['id'=>'feedback-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'feedback-grid-view',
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
            'month_year:date',
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('goal_id');
                }
            ],
            /* 'comment:html',*/
            /* 'performance',*/
            /* 'skill',*/
            /* 'hardwork',*/
            /* 'workload',*/
            /* 'training_ability',*/
            /* 'attitude',*/
            /* 'communication',*/
            /* 'punctuality',*/
            /* 'manegerial_ability',*/
            /* 'others:html',*/
            /* 'training_required:html',*/
            /* 'data:html',*/
             
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            
           /*  [
                'attribute' => 'manager_id',
                'value' => function ($data) {
                    return $data->getManager();
                }
            ],  */
            [
                'attribute' => 'department_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('department_id');
                }
            ],
            [
                'attribute' => 'overall_rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getOverallRate();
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
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_feedback-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#feedback-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['feedback/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#feedback-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

