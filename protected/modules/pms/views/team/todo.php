<?php
use app\components\grid\TGridView;
use app\models\User;
use app\modules\pms\models\Task;
use app\modules\todo\widgets\TodoFormListWidget;
use yii\helpers\Html;
use yii\helpers\Url;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Team $searchModel
 */

?>
<div class="wrapper">
	<div class="card">
		<div class="card-body">
			<h3>
			<?php echo Yii::t('app','Today Work')?>
			
			</h3>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
                <?php echo Yii::t('app','Pending Work')?>
        </div>
        <?php if(isset($total_time)){?>
		<div class="row p-2">
			<div class="col-md-4">
				<h5><?php echo Yii::t('app','Total Time')?>: <?= \Yii::$app->formatter->asHours($total_time)?></h5>
			</div>
		</div>
		<?php } ?>

		<div class="card-body">

    <?php

    echo TGridView::widget([
        'id' => 'team-grid-view',
        'enableRowClick' => false,
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            // 'id',
            [
                'attribute' => 'full_name',
                'header' => '<a>User</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data . $data->getPresent();
                }
            ],
            [
                'attribute' => 'type_id',
                'header' => '<a>Department</a>',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'attribute' => 'tasks',
                'header' => '<a>Tasks</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return Task::getMyTasksFormatted($data->id);
                }
            ]
        ]
    ]);
    ?>

	<div class="col-12">
	<?php
if (User::hasRankGreaterThan('1000') && ! User::isAdmin()) {
    echo Html::a('Save', [
        'send'
    ], [
        'class' => 'btn btn-success'
    ]);
}
?>
	</div>
			<script> 
$('#bulk_delete_team-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#team-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['team/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#team-pjax-grid'});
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
<?= TodoFormListWidget::widget(['page' => 5]); ?>
</div>
