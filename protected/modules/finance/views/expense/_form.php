<?php
use app\components\TActiveForm;
use app\components\widgets\AutoSumWidget;
use app\models\User;
use kartik\select2\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Expense */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
$form = TActiveForm::begin([
    // 'layout' => 'horizontal',
    'id' => 'expense-form',
    'options' => [
        'class' => 'row'
    ]
]);
?>
  <div class="col-md-12">
     <?php
    echo $form->errorSummary($model);
    ?>
  </div>
	<div class="col-md-6">
      <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
      <?php echo  $form->field($model, 'description')->textarea(['rows' => 8]);  ?>
      <?php echo $form->field($model, 'bill_file')->fileInput() ?>
      <div class="row">
			<div class="col-md-6">
		<?php echo $form->field($model, 'amount')->textInput(['id' => 'amount']) ?>	
            </div>
			<div class="col-md-6">
            		<?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
            		</div>
			<div class="col-md-3">
            		 <?php echo $form->field($model, 'cgst')->textInput(['id' => 'cgst']) ?>	
            		</div>
			<div class="col-md-3">
            		  <?php echo $form->field($model, 'sgst')->textInput(['id' => 'sgst']) ?>
            		</div>
			<div class="col-md-3">
            		 <?php echo $form->field($model, 'igst')->textInput(['id' => 'igst']) ?>
            		</div>
			<div class="col-md-3">
            		 <?php echo $form->field($model, 'tds')->textInput(['id' => 'tds']) ?>
            		</div>
                <?php
                echo AutoSumWidget::widget([
                    'inputSelectors' => [
                        '#cgst',
                        '#sgst',
                        '#tds',
                        '#igst',
                        '#amount'
                    ],
                    'outputSelector' => '#tax-total',
                    'label' => 'Total Amount: '
                ])?>
		</div>
	</div>

	<div class="col-md-3">	
	 <?php echo $form->field($model, 'recurring_type_id')->dropDownList($model->getRecurringTypeOptions()) ?>
      <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>	
      <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions())  ?>	
      	<?php echo $form->field($model, 'invoice_no')->textInput() ?>
      	<?php echo $form->field($model, 'billing_date')->textInput() ?>	
      	<?php echo $form->field($model, 'customer_account')->textInput() ?>	
   </div>
	<div class="col-md-3">
		<div id="expense_file">
         <?php echo $form->field($model, 'check_file')->fileInput()  ?>
          <?php

        echo $form->field($model, 'vendor_id')->widget(Select2::class, [
            'data' => $model->getVendorOptions(),
            'options' => [
                'placeholder' => '---SELECT---'
            ],
            'pluginOptions' => [
                'allowClear' => true
            ]
        ]);
        ?>
         
      </div>
		<div id="check_no_div">
         <?php echo $form->field($model, 'check_no')->textInput(['maxlength' => 255])  ?>
      </div>
      <?php
    echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            // 'minDate' => 0,
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
      <?php
    echo $form->field($model, 'due_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            // 'minDate' => 0,
            'changeMonth' => true,
            'changeYear' => true,
            'autocomplete' => 'off'
        ]
    ])?>
    <?php if(User::isAdmin()){?>
      		 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      <?php }?>	
          <?php echo $form->field($model, 'check_id')->radioList($model->getCheckOptions(), ['prompt' => '']) ?>
    
       </div>
	<div class="form-group col-md-12 text-end">
     <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'expense-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
       </div>
   <?php TActiveForm::end(); ?>
</div>
<script>
   $(document).ready(function () {
   	if($('input[name="Expense[check_id]"]').is(':checked')){
   		var check_id = $('input[name="Expense[check_id]"]:checked').val();
   
   		if(check_id == 1){	
   			$('label[for="expense-check_file"]').html("Cash Memo");
   			$('#expense_file').show();
   			$('#check_no_div').hide();
   		}else if(check_id == 2){
   			$('label[for="expense-check_file"]').html("Cheque File");
   			$('#expense_file').show();
   			$('#check_no_div').show();
   		}else{
   			$('#payment_type, #check_no_div').hide();
   		}
   		
   	}
   });
   
   
   $('input[type="radio"]').change(function() {
   	var check_id = $(this).val();
   	if(check_id == 1){	
   		$('label[for="expense-check_file"]').html("Cash Memo");
   		$('#expense_file').show();
   		$('#check_no_div').hide();
   	}else if(check_id == 2){	
   		$('label[for="expense-check_file"]').html("Cheque File");
   		$('#expense_file').show();
   		$('#check_no_div').show();
   	}else{
   		$('#expense_file, #check_no_div').hide();
   	}
   	
   });
   
</script>