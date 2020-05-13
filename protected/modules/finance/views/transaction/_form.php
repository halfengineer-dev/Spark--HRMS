<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Transaction */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    //
    'id' => 'transaction-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'account')->textInput(['maxlength' => 32])  ?>
                              <?php echo $form->field($model, 'ifsc')->textInput(['maxlength' => 32])  ?>
                              <?php echo $form->field($model, 'mobile')->textInput(['maxlength' => 32])  ?>
                              <?php //echo $form->field($model, 'model_id')->dropDownList($model->getModelOptions(), ['prompt' => '']) ?>
                              <?php //echo $form->field($model, 'model_type')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'amount')->textInput(['maxlength' => 255]) ?>
                     </div>
	<div class="col-md-6">
                  <?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
                              <?php echo $form->field($model, 'remarks')->textInput(['maxlength' => 255]) ?>
                              <?php /*echo  $form->field($model, 'response')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'response')->textarea(['rows' => 6]); */ ?>
                              <?php /*echo $form->field($model, 'transaction')->textInput(['maxlength' => 255]) */ ?>
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?> 
                             <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>                        
      <?php

    echo $form->field($model, 'completed_on')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d', strtotime('+30 days')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
               </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'transaction-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>