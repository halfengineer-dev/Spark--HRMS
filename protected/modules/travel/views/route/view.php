<?php
use app\components\TRichTextEditor;
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Route */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Travels'),
    'url' => [
        '/travel'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Routes'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="route-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'route-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'title',
                'destination',
                'departure_date:datetime',
                'arrival_date:datetime',
                [
                    'attribute' => 'mode',
                    'format' => 'raw',
                    'value' => $model->getMode()
                ],
                [
                    'attribute' => 'request_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('request_id')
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
			<div class="route-panel">
            <?php
            $this->context->startPanel();

            $this->context->addPanel('Agendas', 'agendas', 'Agenda', $model, 'travel', true, Url::to([
                '/travel/agenda/add',
                'route_id' => $model->id
            ]));

            if ($model->isApproved()) {
                $this->context->addPanel('Accomodations', 'accomodations', 'Accomodation', $model, 'travel', true, Url::to([
                    '/travel/accomodation/add',
                    'route_id' => $model->id
                ]));

                $this->context->addPanel('Bookings', 'bookings', 'Booking', $model, 'travel', true, Url::to([
                    '/travel/booking/add',
                    'route_id' => $model->id
                ]));

                $this->context->addPanel('Events', 'events', 'Event', $model, 'travel', true, Url::to([
                    '/travel/event/add',
                    'route_id' => $model->id
                ]));

                $this->context->addPanel('Expenses', 'expenses', 'Expense', $model, 'travel', true, Url::to([
                    '/travel/expense/add',
                    'route_id' => $model->id
                ]));
            }
            $this->context->addPanel('Participants', 'participants', 'Participant', $model, 'travel', true, Url::to([
                '/travel/participant/add',
                'route_id' => $model->id
            ]));

            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
        
  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  </div>