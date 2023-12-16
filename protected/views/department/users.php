<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\base\BasePageHeader;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\training\models\search\Session $searchModel
 */
?>
<div class="wrapper">
	<div class="card">

		<div class="platform-view">
				<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	<div id="success-message" class="alert alert-info "
		style="display: none;">
		<div class="flash-success alert-link">Department Updated</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="team-index"></div>
		
<?php if (User::hasRankGreaterThan('1000')) echo Html::a('Add User',"#",['class'=>'btn btn-info','id'=>"bulk_delete_users-grid"])?>
<?php if (User::hasRankGreaterThan('1000')) echo Html::a('Done',($model->getUrl('view',$model->id)),['class'=>'btn btn-danger  float-end'])?>
<?php Pjax::begin(['id'=>'users-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    echo TGridView::widget([
        'id' => 'users-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'columns' => [
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::hasRankGreaterThan('1000')
            ],
            'id',
            'full_name',
            [
                'attribute' => 'type_id',
                'label' => 'Department',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'value' => function ($data) {
                    return $data->department;
                }
            ],
            [
                'attribute' => 'role_id',
                'label' => 'Designation',
                'filter' => isset($searchModel) ? $searchModel->getRoleOptions() : null,
                'value' => function ($data) {
                    return $data->role;
                }
            ],

            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
	</div>
</div>
<script> 
$('#bulk_delete_users-grid').click(function(e) {
	 e.preventDefault();
	 var keys = $('#users-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['/department/add-users','id'=>$model->id])?>', 
				type : "POST",
				data : {
					'Users[ids]' : keys,
				},
				success : function( response ) {
					console.log(response);
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#users-pjax-grid'});
						 $("#success-message").show(); 
					}
				}
		     });
	 } else {
		alert('Please select Users ');
	 }
});

</script>

