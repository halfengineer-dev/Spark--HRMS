<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Withdrawal */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Withdrawals'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="withdrawal-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'withdrawal-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'amountCurrency',
                [
                    'attribute' => 'currency_type_id',
                    'value' => $model->currency
                ],
                'transaction',
                [
                    'attribute' => 'company_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('company_id')
                ],
                [
                    'attribute' => 'invoice_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('invoice_id', true)
                ],

                'converted_on:datetime',
                'payment_link:url',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
                // [
                // 'attribute' => 'state_id',
                // 'format' => 'raw',
                // 'value' => $model->getStateBadge()
                // ],
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <?php  echo TRichTextEditor::process($model->detail); ?>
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
			<div class="team-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>
<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>

