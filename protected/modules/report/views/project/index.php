<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui\ProgressBar;
use app\components\TGridView;
use yii\widgets\Pjax;
use app\models\User;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index');*/
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Projects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			
				<div
					class="project-index">

<?=  \app\components\PageHeader::widget(); ?>


  </div>
			
		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
		<?php Pjax::begin(['id'=>'project-pjax-grid']); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'project-grid-view',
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
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                'value' => function ($data) {
                return $data->getRelatedDataLink('type_id');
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
            'planned_end_date:date',
            
           
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            [
                'attribute' => 'progress_id',
                'value' => function ($data) {
                return  $data->progress_id;
                }
            ],
           
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_project-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#project-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['project/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#project-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>
</div>
			</div>
		</div>
	</div>

</div>

