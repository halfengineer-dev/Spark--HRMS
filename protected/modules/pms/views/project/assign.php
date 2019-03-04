<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;
use yii\widgets\Pjax;


/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index');*/
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Projects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class=" panel ">
				<div
					class="project-index">

<?=  \app\components\PageHeader::widget(); ?>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
  </div>
			</div>
		</div>
		
		
		<div class="panel panel-margin">
			<div class="panel-body">
				
		<div class="content-section clearfix">
			<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>

<?php Pjax::begin(['id'=>'project-pjax-grid']); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'assign-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'app\components\TCheckboxColumn',
                'userData' => $model->id,
                'checkboxOptions' => function ($data,$key,$index,$widget) {
                    return [
                        'checked' => $data->isProjectUser($widget->userData)
                    ];
                },
               // 'visible' => User::isAdmin()
            ],
            
            'id',
            'full_name',
            'role_id',
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<?php echo Html::a('Add','#',['class'=>'multiple-delete glyphicon glyphicon-plus','id'=>"bulk_add_project-team"])?>

<?php echo Html::a('Done',Url::toRoute(['add-platform','id' => $model->id]),['class'=>'multiple-delete glyphicon glyphicon-ok','id'=>"bulk_add_project-team"])?>
</div>
		
		
		
		
		
		
</div>
			</div>
		</div>
	</div>


<script> 
$('#bulk_add_project-team').click(function(e) {
	e.preventDefault();
	 var ProjectId = <?= $model->id?>;
	 var keys = $('#assign-grid-view').yiiGridView('getSelectedRows');
	 if ( keys != '' ) {
		var ok = confirm("Do you really want to add these users?");
			
		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['project/add-team'])?>', 
				type : "POST",
				data : {
					ids : keys,
					pId : ProjectId
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#project-pjax-grid'});
						 $('#bulk_add_project-team').empty();
						 $('#bulk_add_project-team').append('Added');
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

