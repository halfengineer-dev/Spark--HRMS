<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\ytd\models\Setting */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    //
    'id' => 'setting-form',

    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'year')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'std_deduction')->textInput(['maxlength' => 16]) ?>
                              <?php echo $form->field($model, 'level_one_rate')->textInput(['maxlength' => 16]) ?>
                              <?php echo $form->field($model, 'level_two_rate')->textInput(['maxlength' => 16]) ?>
                              <?php echo $form->field($model, 'level_three_rate')->textInput(['maxlength' => 16]) ?>
                     </div>
	<div class="col-md-6">
                  <?php echo $form->field($model, 'level_four_rate')->textInput(['maxlength' => 16]) ?>
                              <?php echo $form->field($model, 'ses_charge')->textInput(['maxlength' => 16]) ?>
                              <?php echo $form->field($model, 'min_rebate')->textInput(['maxlength' => 16]) ?>
                              <?php // echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>         </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'setting-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>