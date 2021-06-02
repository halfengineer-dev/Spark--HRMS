<?php
use app\base\BasePageHeader;
use app\models\File;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\components\TActiveForm;
use yii\helpers\Html;
use app\modules\finance\models\Vendor;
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

			<div class="transaction">

    <?php $form = TActiveForm::begin(); ?>
     <?php

        echo $form->field($formModel, 'id')->label('Vendor')->dropDownList(Vendor::listData(Vendor::findActive()->all()),['disabled' => true])?>

        <?= $form->field($formModel, 'bank_account') ?>
        <?= $form->field($formModel, 'bank_ifsc') ?>
        
    
        <div class="form-group">
            <?= Html::submitButton('Confirm', ['class' => 'btn btn-primary']) ?>
        </div>
    <?php TActiveForm::end(); ?>

			</div>
			<!-- transaction -->
		</div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php
        echo \app\components\TDetailView::widget([
            'id' => 'expense-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
                // 'title',
                // [
                // 'attribute' => 'currency_id',
                // 'format' => 'raw',
                // 'value' => $model->getRelatedDataLink('currency_id')
                // ],
                'amountCurrency',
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
                    'value' => ($model->bill_file != null) ? File::findByKey($model->bill_file)->linkify() : ""
                ],
                [
                    'attribute' => 'check_file',
                    'format' => 'raw',
                    'value' => ($model->check_file != null) ? File::findByKey($model->check_file)->linkify() : ""
                ],
                'check_no',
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
            $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
         <?php echo CommentsWidget::widget(['model'=>$model]); ?>
      
</div>