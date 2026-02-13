<?php
use app\components\TRichTextEditor;
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Request */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Travels'),
    'url' => [
        '/travel'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="request-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'request-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'name',
                'destination',
                'travel_date:date',
                'return_date:date',
                [
                    'attribute' => 'mode',
                    'format' => 'raw',
                    'value' => $model->getMode()
                ],
                [
                    'attribute' => 'employee_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('employee_id')
                ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                    'attribute' => 'type_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('type_id')
                ],
                'created_on:datetime',
                'updated_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
        <div> Purpose : <?= TRichTextEditor::process($model->purpose ?? '-');?></div>
			<div> Conclusion :  <?= TRichTextEditor::process($model->conclusion ?? '-');?></div>
         <?php
        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="request-panel">
           <?php
        $this->context->startPanel();

        $this->context->addPanel('Routes', 'routes', 'Route', $model);
        $this->context->addPanel('Agenda', 'agendas', 'Agenda', $model);
        if ($model->isApproved()) {
            $this->context->addPanel('Bookings', 'bookings', 'Booking', $model);
            $this->context->addPanel('Accomodations', 'accomodations', 'Accomodation', $model);
            $this->context->addPanel('Events', 'events', 'Event', $model);
            $this->context->addPanel('Expenses', 'expenses', 'Expense', $model);
            $this->context->addPanel('Participants', 'participants', 'Participant', $model);
        }

        $this->context->addPanel('Feeds', 'feeds', 'Feed', $model);
        $this->context->addPanel('Files', 'files', 'File', $model);
        $this->context->endPanel();
        ?>

         
         </div>
		</div>
	</div>
        
  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  </div>