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
$project = $_GET['id']?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="team-index">

<?=  \app\components\PageHeader::widget(); ?>


  </div>
		
<?php if (User::hasRole('Manager')) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-plus','id'=>"bulk_delete_team-grid"])?>
<?php Pjax::begin(['id'=>'team-pjax-grid']); ?>




    <?php

    echo TGridView::widget([
        'id' => 'team-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::hasRole('Manager')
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
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'header' => '<a>Assigned Tasks</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getTasks()->count();
                }
            ],
            [
                'header' => '<a>Availability</a>',
                'format' => 'boolean',
                'value' => function ($data) {
                    return $data->getTasks()->count() > 2 ? 0 : 1;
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
$('#bulk_delete_team-grid').click(function(e) {
	 e.preventDefault();
	 var keys = $('#team-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['/pms/team/add','id'=>$project])?>', 
				type : "POST",
				data : {
					'Team[ids]' : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#team-pjax-grid'});
					}
				}
		     });
	 } else {
		alert('Please select Team ');
	 }
});

</script>

