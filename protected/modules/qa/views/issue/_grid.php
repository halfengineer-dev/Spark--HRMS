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
 * @var app\modules\qa\models\search\Issue $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_issue-grid"])?>
<?php Pjax::begin(['id'=>'issue-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'issue-grid-view',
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
            'url:url',
            /*'steps_to_reproduce:html',*/
            /* 'description:html', */
            /*
             * ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
             * 'value' => function ($data) { return $data->getType(); },],
             */
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'test_request_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('test_request_id');
                }
            ],
            [
                'attribute' => 'frequency',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getFrequencyOptions() : null,
                'value' => function ($data) {
                    return $data->getFrequency();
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
$('#bulk_delete_issue-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#issue-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['issue/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#issue-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

