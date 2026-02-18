<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Accomodation */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Travels'),
    'url' => [
        '/travel'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Accomodations'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="accomodation-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'accomodation-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
            /*'title',*/
            'address:html',
                'check_in:datetime',
                'check_out:datetime',
                'confirmation_no',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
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
            
                'created_on:datetime',
                'updated_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <?php  ?>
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
			<div class="accomodation-panel">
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