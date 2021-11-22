<?php
use app\components\Json2Table;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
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

                [
                    'attribute' => 'model_id',
                    'format' => 'raw',
                    'value' => $model->getModel()->linkify()
                ],
                [
                    'attribute' => 'amount',
                    'format' => 'raw',
                    'value' => $model->getAmountWithCurreny()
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
			<?php  echo Json2Table::formatContent($model->response)?>
			</div>
		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="transaction-panel">
			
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