<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\Event $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_event-grid"])?>
<?php Pjax::begin(['id'=>'event-pjax-grid']); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'event-grid-view',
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
            
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            [
                'attribute' => 'machine_event_id',
                'filter' => isset($searchModel) ? $searchModel->getMachineEventOptions() : null,
                'value' => function ($data) {
                    return $data->getMachineEvent();
                }
            ],
            [
                'attribute' => 'event_type_id',
                'filter' => isset($searchModel) ? $searchModel->getEventTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getEventType();
                }
            ],
            [
                'attribute' => 'date',
                'format' => 'raw',
                'value' => function ($data) {
                    return date("Y-m-d l", strtotime($data->date));
                }
            ],
            'time:time',
            // 'created_on:datetime',
            /*
             * [
             * 'attribute' => 'created_by_id',
             * 'format'=>'raw',
             * 'value' => function ($data) { return $data->getRelatedDataLink('created_by_id'); },
             * ],
             */
            
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_event-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#event-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['event/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#event-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

