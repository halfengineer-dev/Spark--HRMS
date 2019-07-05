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
 * @var app\models\search\User $searchModel
 */

?>
<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id' => 'user-pjax-grid']); ?>

<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk-delete"])?>
    <?php

    echo TGridView::widget([
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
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
            'full_name',
            'email:email',
            [
                'attribute' => 'Task Count',
                'value' => function ($data) {
                    return isset($data->countMyTasks) ? $data->countMyTasks : "NA";
                }
            ],
            [
                'attribute' => 'Emp ID',
                'value' => function ($data) {
                    return isset($data->profile) ? $data->profile->emp_code : "NA";
                }
            ],
            [
                'attribute' => 'Company',
                'value' => function ($data) {
                    return isset($data->profile) ? $data->profile->company->title : "NA";
                }
            ],
            [
                'attribute' => 'Department',
                'value' => function ($data) {
                    return isset($data->department) ? $data->department : "NA";
                }
            ],
            [
                'attribute' => 'Role',
                'value' => function ($data) {
                return isset($data->role) ? $data->role : "NA";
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
                 'attribute' => 'User Timer',
                 'value' => function ($data) {
                 return ($data->getTimer() != null) ? $data->getTimer() : "";
                 }
                 ],

            'created_on:datetime',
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
	 var keys = $('#w0').yiiGridView('getSelectedRows');
	 //console.log('keys '+keys);

	 if ( keys != '' ){

		 alert("Do you really want to delete these items?");
		
		 var url = '<?php echo Url::toRoute(['user/mass','action'=>'delete']);?>';
			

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

