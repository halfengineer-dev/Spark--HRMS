<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\helpdesk\widgets\TimerWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tickets'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="ticket-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="col-sm-6">
				<div class="row">
			<div class="col-sm-8">
				<?php
            if ($model->conclusion != null) {
                ?>		<div class="panel-heading panel-bg">
    			<h5><strong>CONCLUSION : </strong></h5>
   			 </div>
   			 <div class="panel-body">
   			 	 <p><?php echo HtmlPurifier::process($model->conclusion); ?> </p>
   			 </div>
					
				<hr />
						<?php }?>
				
				<div class="panel-heading panel-bg"><h5><strong>DESCRIPTION : </strong></h5></div>
					 <div class="panel-body">
						<?php  echo HtmlPurifier::process($model->description);?>
						</div>
		
			</div>
			
			<div class="col-sm-4">
			<?php
if (Yii::$app->user->id == $model->assign_to_id) {
    echo TimerWidget::widget([
        'model' => $model,
        'model_id' => $model->id
    ]);
}
?>
			</div>
			
			</div>
			</div>

			<div class="col-sm-6">
		
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'ticket-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'title',*/
            [
                'attribute' => 'helpdesk_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('helpdesk_id')
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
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
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ],
            'start_date:date',
            'end_date:date',
            'EstimatedTime',
            'ActualTime',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>


</div>
		<div class="panel">
       <?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions()
    ]);
    ?>

		
</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="ticket-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

	</div>
</div>
