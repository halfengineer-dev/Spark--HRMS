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
 * @var app\modules\training\models\search\Session $searchModel
 */
$session = $_GET['id']?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="session-index">

<?=  \app\components\PageHeader::widget(['title'=>'Users']); ?>


  </div>
  </div>
  <div class="panel">
  <div class="panel-body">
  <?php if (User::isManager()) echo Html::a('','#',['class'=>'fa fa-plus btn-success btn','id'=>"bulk_delete_session-grid"])?>
<?php Pjax::begin(['id'=>'session-pjax-grid']); ?>




    <?php
    
    echo TGridView::widget([
        'id' => 'session-grid-view',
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
                'visible' => User::isManager()
            ],
            
            'id',
            'full_name',
            
            [
                'attribute' => 'type_id',
                'label' =>'Department',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'value' => function ($data) {
                    return $data->department;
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
            
            'created_on:datetime',
            
          /*   [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ], */
            
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
  </div></div>
		


	</div>
</div>
<script> 
$('#bulk_delete_session-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#session-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		//var ok = confirm("Do you really want to add ?");

		//if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['/poll/post/assign','id'=>$session])?>', 
				type : "POST",
				data : {
					'Session[ids]' : keys,
				},
				success : function( response ) {
					
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#session-pjax-grid'});
					}
				}
		     });
		//}
	 } else {
		alert('Please select attendees ');
	 }
});

</script>

