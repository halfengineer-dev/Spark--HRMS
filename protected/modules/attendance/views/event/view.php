<?php

use app\modules\comment\widgets\CommentsWidget;


use app\base\BasePageHeader;



use app\modules\workflow\widgets\UserAction;


/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Event */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Attendances'), 'url' => ['/attendance']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Events'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="event-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'event-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            'date:date',
            'time:time',
            [
                'attribute' => 'machine_event_id',
                'format'=>'raw',
                'value' => $model->machineEvent,
            ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
			'attribute' => 'user_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('user_id'),
			],
            'created_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  ?>

		<?php				echo UserAction::widget ( [
						'model' => $model,
						'attribute' => 'state_id',
						'states' => $model->getStateOptions ()
				] );
				?>

	
</div>
 </div>


	<div class=" panel ">
				<div class=" panel-body ">
					<div
						class="event-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

	<div class=" panel ">
	

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
		
	</div>
</div>
