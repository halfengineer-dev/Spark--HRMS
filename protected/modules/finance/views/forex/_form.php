<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Forex */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_INLINE,
    'id' => 'forex-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'amount')->textInput() ?>
                              <?php echo $form->field($model, 'conversion_rate')->textInput(['maxlength' => 10])  ?>
                              <?php echo $form->field($model, 'deal_id')->textInput() ?>
                              <?php echo $form->field($model, 'converted_amount')->textInput() ?>
                     </div>
	<div class="col-md-6">
                  <?php echo $form->field($model, 'taxes')->textInput(['maxlength' => 32])  ?>
                              <?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
                              <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => ''])  ?>
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>         </div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'forex-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>