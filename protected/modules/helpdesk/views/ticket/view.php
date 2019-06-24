<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\helpdesk\models\Ticket;
/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Helpdesks'), 'url' => ['/helpdesk']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tickets'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="ticket-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
		<div class="col-sm-6">
		<p>
		<strong>Ticket Code: </strong>
		<?= date('Y', strtotime($model->created_on)).":". $model->id?>
		</p>
			<p>
					<strong>CONCLUSION : </strong> <?php echo $model->conclusion;?>  </p> 
		</div>
		
		<div class="col-sm-6">
		
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'ticket-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            /*'title',*/
            'description:html',
            [
			'attribute' => 'helpdesk_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('helpdesk_id'),
			],
            [
			'attribute' => 'type_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('type_id'),
			],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority('priority_id')
            ],
            [
                'attribute' => 'assign_to_id',
                'format'=>'raw',
                'value' => $model->getRelatedDataLink('assign_to_id'),
            ],
            'start_date:datetime',
            'end_date:datetime',
            [
                'attribute' => 'estimated_time',
                'value' => Ticket::convert_seconds($model->estimated_time)
            ],
            [
                'attribute' => 'actual_time',
                'value' => ($model->actual_time != 0) ? Ticket::convert_seconds($model->actual_time) : ""
            ],
            'created_on:datetime',  
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>
</div>

<?php  echo $model->description;?>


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
						class="ticket-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
