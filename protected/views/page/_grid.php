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
 * @var app\models\search\Page $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk-delete"])?>

<?php

Pjax::begin([
    "enablePushState" => false,
    "enableReplaceState" => false,
    'id' => 'page-pjax-grid'
]);
echo TGridView::widget([
    'id' => 'page-grid-view',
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
        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
        
        'id',
        'title',
            /* 'description:html',*/
            [
            'attribute' => 'state_id',
            'format' => 'raw',
            'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
            'value' => function ($data) {
                return $data->getStateBadge();
            }
        ],
        [
            'attribute' => 'type_id',
            'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
            'value' => function ($data) {
                return $data->getType();
            }
        ],
        'created_on:datetime',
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
            'template' => '{view} {update} {delete}',
            'header' => '<a>Actions</a>'
        ]
    ]
]);
?>
<?php Pjax::end(); ?>
<script>

$('#bulk-delete').click(function(e){
	
	e.preventDefault();
	 var keys = $('#page-grid-view').yiiGridView('getSelectedRows');
	 //console.log('keys '+keys);

	 if ( keys != '' ){

		 alert("Do you really want to delete these items?");
		
		 var url = '<?php echo Url::toRoute(['page/mass','action'=>'delete']);?>';
			

	     $.ajax({
			url  : url,
			type : "POST",
			data : {"ids" : keys},
			success : function( response ){
				if ( response.status == "OK" ){
					 $("#error_flash").show();
					 
					 $.pjax.reload({container: '#page-pjax-grid'});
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