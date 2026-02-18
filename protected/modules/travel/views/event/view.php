<?php
use app\components\TRichTextEditor;
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Event */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Travels'),
    'url' => [
        '/travel'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Events'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="event-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'event-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'title',
                'start_time:datetime',
                'end_time:datetime',
                'confirmation_no',
                [
                    'attribute' => 'charges',
                    'value' => function ($data) {
                        return Yii::$app->formatter->asCurrency($data->charges, $data->currency->name ?? 'inr');
                    },
                    'format' => 'raw'
                ],
                [
                    'attribute' => 'extra_charges',
                    'value' => function ($data) {
                        return Yii::$app->formatter->asCurrency($data->extra_charges, $data->currency->name ?? 'inr');
                    },
                    'format' => 'raw'
                ],
                [
                    'attribute' => 'amount',
                    'value' => function ($data) {
                        return Yii::$app->formatter->asCurrency($data->getAmount(), $data->currency->name ?? 'inr');
                    },
                    'format' => 'raw'
                ],
                [
                    'attribute' => 'request_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('request_id')
                ],
                [
                    'attribute' => 'route_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('route_id')
                ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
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
			<div class="event-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
        
  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  </div>