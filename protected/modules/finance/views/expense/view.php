<?php
use app\base\BasePageHeader;
use app\models\File;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Expense */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Expenses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="expense-view">
         <?php echo BasePageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php
        echo \app\components\TDetailView::widget([
            'id' => 'expense-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'title',
                // [
                // 'attribute' => 'currency_id',
                // 'format' => 'raw',
                // 'value' => $model->getRelatedDataLink('currency_id')
                // ],
                [
                    'label' => 'Amount',
                    'value' => Yii::$app->formatter->asCurrency($model->amount, $model->currency->name),
                    'format' => 'raw'
                ],
                [
                    'label' => 'CGST',
                    'value' => Yii::$app->formatter->asCurrency($model->cgst, $model->currency->name),
                    'format' => 'raw'
                ],
                [
                    'label' => 'SGST',
                    'value' => Yii::$app->formatter->asCurrency($model->sgst, $model->currency->name),
                    'format' => 'raw'
                ],
                [
                    'label' => 'IGST',
                    'value' => Yii::$app->formatter->asCurrency($model->igst, $model->currency->name),
                    'format' => 'raw'
                ],
                [
                    'label' => 'TDS',
                    'value' => Yii::$app->formatter->asCurrency($model->tds, $model->currency->name),
                    'format' => 'raw'
                ],
                [
                    'label' => 'Total Amount',
                    'value' => Yii::$app->formatter->asCurrency($model->getTotalTaxAmount(), $model->currency->name)
                ],
                'day:date',
                'due_date:date',
                [
                    'attribute' => 'check_id',
                    'format' => 'raw',
                    'value' => $model->check
                ],

                [
                    'attribute' => 'bill_file',
                    'format' => 'raw',
                    'value' => $model->getBillFileLink()
                ],
                [
                    'attribute' => 'check_file',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('check_file', true)
                ],
                'check_no',
                'invoice_no',
                'billing_date',
                'customer_account',
                [
                    'attribute' => 'recurring_type_id',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return $data->getRecurringTypeTitle('recurring_type_id');
                    }
                ],
                [
                    'attribute' => 'vendor_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('vendor_id')
                ],
                [
                    'attribute' => 'type_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('type_id')
                ],
                   /*  [
                    'attribute' => 'state_id',
                    'format'=>'raw',
                    'value' => $model->getStateBadge(),], */
                    /*'description:html',*/
                    [
                    'attribute' => 'company_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('company_id')
                ],
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <br>
			<p>
				<strong>DESCRIPTION: </strong>
            <?php  echo $model->description;?> 
         </p>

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
			<div class="expense-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Transactions', 'transactions', 'Transaction', $model /* ,null,true */);
            $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
         <?php echo CommentsWidget::widget(['model'=>$model]); ?>
      
</div>