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
 * @var app\models\search\Feed $searchModel
 */

?>
<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id' => 'feed-pjax-grid']); ?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk-delete"])?>
    <?php

    echo TGridView::widget([
        'id' => 'feed-grid-view',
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
            'content:html',
            'user_ip',
            'user_agent',
            /*  [ 
										'attribute' => 'state_id',
										'format' => 'raw',
										'filter' => isset ( $searchModel ) ? $searchModel->getStateOptions () : null,
										'value' => function ($data) {
											return $data->getStateBadge ();
										} 
								],
								[ 
										'attribute' => 'type_id',
										'filter' => isset ( $searchModel ) ? $searchModel->getTypeOptions () : null,
										'value' => function ($data) {
											return $data->getType ();
										} 
								],
								'model_type',
								'model_id',*/
								[
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'template' => '{view} {delete}',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script>

$('#bulk-delete').click(function(e){
	
	e.preventDefault();
	 var keys = $('#feed-grid-view').yiiGridView('getSelectedRows');
	 //console.log('keys '+keys);

	 if ( keys != '' ){

		 alert("Do you really want to delete these items?");
		
		 var url = '<?php echo Url::toRoute(['feed/mass','action'=>'delete']);?>';
			

	     $.ajax({
			url  : url,
			type : "POST",
			data : {"ids" : keys},
			success : function( response ){
				if ( response.status == "OK" ){
					 $("#error_flash").show();
					 
					 $.pjax.reload({container: '#p0'});
				}else{ 
					 $("#error_flash").hide();
				}
			}
	     });

		 
	 }else{
		
		alert('Please select items to delete');
	 }
	 
});

</script>
