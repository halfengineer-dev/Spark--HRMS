<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\company\models\Bank;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\pms\models\Payment;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Invoice */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Invoices'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="invoice-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<div class="card-header">
						<h4>Description</h4>
					</div>
					<div class="card-body">
                    <?php  echo TRichTextEditor::process($model->description);?>
                </div>

				</div>

				<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'invoice-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],
            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('milestone_id')
            ],
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('client_id')
            ],
            'invoiced_on:date',
            'paid_on:datetime',
            'amountCurrency',
            'gst',
            'transaction',
            [
                'attribute' => 'transaction_type_id',
                'value' => $model->getTransactionType()
            ],
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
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
	<div class="card">
		<div class="card-body">
<?php if($model->company && $model->company->activeEntity) {?>
			<b>1. Online/Paypal:</b>
			<p
				style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; text-align: left;">
											<?php
    echo '<hr>';
    $entity = $model->company->activeEntity;
    $link = $entity->website . Url::to([
        '/payment',
        'a' => $model->amount,
        'c' => $model->currency . '',
        'd' => preg_replace('/[^A-Za-z0-9\-]/', '', $model)
    ]);
    echo Html::a($link, $link);

    echo '<hr>';
    ?></p>
        
	
        <?php
    $banksQuery = $model->company->getBanks()->andWhere([
        'state_id' => Bank::STATE_ACTIVE,
        'type_id' => $model->currency_type_id
    ]);
    if ($banksQuery->count()) {
        echo '<b>2. Paypal/Payoneer</b>';
        foreach ($banksQuery->each() as $bank) {
            echo $bank->getPaymentMethodData($bank, Payment::TYPE_PAYPAL_PAYONEER);
        }
    }
    ?>
        <hr>
        
        <?php
    $banksQuery = $model->company->getBanks()->andWhere([
        'state_id' => Bank::STATE_ACTIVE,
        'type_id' => $model->currency_type_id
    ]);
    if ($banksQuery->count()) {
        echo '<b>3. WireTransfer/ACH/NEFT</b>';
        foreach ($banksQuery->each() as $bank) {
            echo $bank->getPaymentMethodData($bank, Payment::TYPE_WIRETRANSFER);
        }
    }
    ?>
         <hr>
         <?php } ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="invoice-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Withdrawals', 'withdrawals', 'Withdrawal', $model);
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	
</div>
