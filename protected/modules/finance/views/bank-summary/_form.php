<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\BankSummary */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        //'layout' => 'horizontal',
        'id' => 'bank-summary-form'
    ]);

    echo $form->errorSummary($model);
    ?>

    <div class="col-md-6">
    	 <?php echo $form->field($model, 'bank_account_id')->dropDownList($model->getBankAccountOptions())  ?>
    	  <?php echo $form->field($model, 'amount')->textInput() ?>
    	  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
    </div>
    <div class="col-md-6">
    	<?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
    	<?php

        echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class, [
            // 'dateFormat' => 'php:Y-m-d',
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'minDate' => date('Y-m-d', strtotime('-7 days')),
                'maxDate' => date('Y-m-d'),
                'changeMonth' => true,
                'changeYear' => true
            ]
        ])?>
        <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>
    </div>
		
	 		

		 <?php //echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		
 	 <div class="form-group">
		<div
			class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'bank-summary-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
