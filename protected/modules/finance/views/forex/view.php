<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Forex */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Finances'),
    'url' => [
        '/finance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Forexes'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="forex-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'forex-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'title',
                [
                    'attribute' => 'amount',
                    'value' => function ($data) {
                        return Yii::$app->formatter->asCurrency($data->converted_amount, $data->currency->name);
                    },
                    'format' => 'raw'
                ],
                'conversion_rate',
                'deal_id',
                [
                    'attribute' => 'converted_amount',
                    'value' => function ($data) {
                        return Yii::$app->formatter->asCurrency($data->converted_amount, $data->currency->name);
                    },
                    'format' => 'raw'
                ],
                'taxes',
                /* [
                    'attribute' => 'currency_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('currency_id')
                ], */
                [
                    'attribute' => 'company_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('company_id')
                ],
                [
                    'attribute' => 'state_id',
                    'format' => 'raw',
                    'value' => $model->getStateBadge()
                ],
                [
                    'attribute' => 'type_id',
                    'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                    'value' => function ($data) {
                        return $data->getType();
                    }
                ],
                'created_on:datetime',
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
			<div class="forex-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
        
  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  </div>