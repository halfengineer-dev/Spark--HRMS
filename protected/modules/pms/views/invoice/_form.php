<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Invoice */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id . ' ' . Yii::$app->controller->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'invoice-form',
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
	<div class="col-md-9">

		<div class="row">
			<div class="col-sm-6">
		       <?php echo $form->field($model, 'amount')->textInput() ?>	
            </div>
			<div class="col-sm-6">
                 <?php echo $form->field($model, 'currency_type_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
            </div>
		</div>

		<div class="row">
			<div class="col-sm-6">
                    <?php
                    echo $form->field($model, 'invoiced_on')->widget(yii\jui\DatePicker::class, [
                        // 'dateFormat' => 'php:Y-m-d',
                        'options' => [
                            'class' => 'form-control'
                        ],
                        'clientOptions' => [
                            'minDate' => date('Y-m-d'),
                            'changeMonth' => true,
                            'changeYear' => true
                        ]
                    ])?>
    		  </div>
			<div class="col-sm-6">
        		 	  <?php

            echo $form->field($model, 'paid_on')->widget(yii\jui\DatePicker::class, [
                // 'dateFormat' => 'php:Y-m-d',
                'options' => [
                    'class' => 'form-control'
                ],
                'clientOptions' => [
                    'minDate' => date('Y-m-d'),
                    'changeMonth' => true,
                    'changeYear' => true
                ]
            ])?>
        		</div>
		</div>

	 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); ?>
	 		

	</div>
	<div class="col-md-3">

		 <?php echo $form->field($model, 'gst')->textInput() ?>
		 
		 <?php echo $form->field($model, 'transaction')->textInput(['maxlength' => 255]) ?>
		
		  <?php echo $form->field($model, 'transaction_type_id')->dropDownList($model->getTransactionTypeOptions(), ['prompt' => '']) ?>
		  
		  		  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
		  	
	<?php if(User::isAdmin()){?>	
	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		

		 <?php echo $form->field($model, 'milestone_id')->dropDownList($model->getMilestoneOptions(), ['prompt' => '---SELECT---'])  ?>

		 <?php //echo $form->field($model, 'client_id')->dropDownList($model->getClientOptions(), ['prompt' => '---SELECT---']) ?>

		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '---SELECT---']) ?>
	 			</div>

	<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'invoice-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
  </div>

    <?php TActiveForm::end(); ?>

</div>
