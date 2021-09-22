<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\modules\overtime\models\Employee;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\training\models\search\Session $searchModel
 */
$record = $_GET['id']?>
<div class="wrapper">
	<div class="card">

		<div class="session-index">

<?=  \app\components\PageHeader::widget(['title'=>'Select Employees']); ?>

</div>
	</div>



	<div class="card ">
		<div class="card-body">
                    <?php

                    echo Html::a('', '#', [
                        'class' => 'fa fa-plus btn-success btn',
                        'id' => "bulk_delete_record-grid"
                    ]);

                    ?>
<?php Pjax::begin(['id'=>'record-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
					<div class="content-section clearfix">
				<div class="card-body">

    <?php

    echo TGridView::widget([
        'id' => 'record-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn'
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
                'label' => 'Pending Tasks Count',
                'format' => 'raw',
                'value' => function ($data) {
                    return Employee::getPendingTaskCount($data->id);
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

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
			</div>
		</div>
	</div>
	<script> 
$('#bulk_delete_record-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#record-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		//var ok = confirm("Do you really want to add ?");

		//if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['/overtime/record/select-employees','id'=>$record])?>', 
				type : "POST",
				data : {
					'Record[ids]' : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#record-pjax-grid'});
					}
				}
		     });
		//}
	 } else {
		alert('Please select employees ');
	 }
});

</script>


</div>
