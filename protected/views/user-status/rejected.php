<?php

use app\components\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\User;
use yii\widgets\Pjax;


/* @var $this yii\web\View */
/* @var $searchModel app\models\search\UserStatus */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', ''), 'url' => ['/']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class=" panel ">

		<div class="user-status-view panel-body">
			<h2>
			<?php echo Yii::t('app','Rejected User Statuses')?>
			
			</h2>
		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_user-status-grid"])?>
<?php Pjax::begin(['id'=>'user-status-pjax-grid']); ?>
    <?php echo TGridView::widget([
    	'id' => 'user-status-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions'=>['class'=>'table table-bordered'],
        'columns' => [
           // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
           [ 
								'name' => 'check',
								'class' => 'yii\grid\CheckboxColumn',
								'visible' => User::isAdmin () 
						],

            'id',
            'date:date',
            /* 'work_done:html',*/
            /* 'work_pending:html',*/
            [
                'attribute' => 'work_time',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->convert_seconds($data->work_time);
                }
                ],
            /* 'extra_work:html',*/
                [
                    'attribute' => 'extra_time',
                    'format' => 'raw',
                    'value' => function ($data) {
                    return $data->convert_seconds($data->extra_time);
                    }
                    ],
                    [
                        'attribute' => 'final_time',
                        'format' => 'raw',
                        'value' => function ($data) {
                        return $data->convert_seconds($data->final_time);
                        }
                        ],
            [
			'attribute' => 'state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
			'value' => function ($data) { return $data->getStateBadge();  },],
            /* ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },], */
            'created_on:datetime',
           /*  [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				], */

            ['class' => 'app\components\TActionColumn','header'=>'<a>Actions</a>'],
        ],
    ]); ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_user-status-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#user-status-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['user-status/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#user-status-pjax-grid'});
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
