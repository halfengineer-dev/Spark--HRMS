<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\components\Json2Table;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Transaction */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Finances'),
    'url' => [
        '/finance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Transactions'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="transaction-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'transaction-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
                /*'title',*/
                'account',
                'ifsc',
                'mobile',
                'model_id',
                'model_type',
                'amount',
                [
                    'attribute' => 'currency_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('currency_id')
                ],
                [
                    'attribute' => 'bank_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('bank_id')
                ],
                'remarks',
                // 'response:html',
                'transaction',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
                'due_on:datetime',
                'completed_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
      </div>
	</div>
	 <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>
	<div class="card">
		<div class="card-body">
			<div class="transaction-panel">
			<?php  echo Json2Table::formatContent($this->response)?>
			</div>
		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="transaction-panel">
			<?php  echo Json2Table::formatContent($this->response)?>
			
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