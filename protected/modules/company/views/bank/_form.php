<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Bank */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    //
    'id' => 'bank-form'
]);
echo $form->errorSummary($model);
?>
   <div class="row">
		<div class="col-md-6">
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'debit_account_no')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'swift_code')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'ifsc_code')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'bank_key')->textInput(['maxlength' => 32])  ?>
                              <?php echo $form->field($model, 'iban')->textInput(['maxlength' => 32])  ?>
                     </div>
		<div class="col-md-6">
                  <?php echo $form->field($model, 'bank_name')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'address')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>     
                         <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      <?php }?>                        
      <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
      <?php echo $form->field($model, 'country')->dropDownList($model->getCountryOptions(), ['prompt' => '']) ?>
      
               </div>
		<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'bank-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
	</div>
   <?php TActiveForm::end(); ?>
</div>