<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\review\models\search\My $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_my-grid"])?>
<?php Pjax::begin(['id'=>'my-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'my-grid-view',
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
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPerformanceOptions() : null,
                'value' => function ($data) {
                    return $data->getPerformance();
                }
            ],
            [
                'attribute' => 'workload',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getWorkLoadOptions() : null,
                'value' => function ($data) {
                    return $data->getWorkLoad();
                }
            ],
            [
                'attribute' => 'training_ability',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTrainingAbilityOptions() : null,
                'value' => function ($data) {
                    return $data->getTrainingAbility();
                }
            ],
            [
                'attribute' => 'attitude',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getAttitudeOptions() : null,
                'value' => function ($data) {
                    return $data->getAttitude();
                }
            ],
            [
                'attribute' => 'communication',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCommunicationOptions() : null,
                'value' => function ($data) {
                    return $data->getCommunication();
                }
            ],
            [
                'attribute' => 'punctuality',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPunctualityOptions() : null,
                'value' => function ($data) {
                    return $data->getPunctuality();
                }
            ],
            [
                'attribute' => 'manegerial_ability',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getManegerialAbilityOptions() : null,
                'value' => function ($data) {
                return $data->getManegerialAbility();
                }
                ],
            /* 'others:html',*/
            /* 'training_required:html',*/
            /* 'data:html',*/
            /* 'new_skill:html',*/
            /* 'proactive_action:html',*/
            /* 'manager_review:html',*/
            /* 'suggestion:html',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
          /*   ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },], */
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('goal_id');
                }
            ],
            [
                'header' => 'User',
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
$('#bulk_delete_my-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#my-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['my/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#my-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

