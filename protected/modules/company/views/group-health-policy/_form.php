<?php
use app\components\TActiveForm;
use app\models\User;
use borales\extensions\phoneInput\PhoneInput;
use yii\helpers\Html;
use yii\jui\DatePicker;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\GroupHealthPolicy */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_INLINE,
    'id' => 'group-health-policy-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'policy_number')->textInput(['maxlength' => 255]) ?>
                              <?php
                            echo $form->field($model, 'start_date')->widget(DatePicker::class, [
                                // 'dateFormat' => 'php:Y-m-d',
                                'options' => [
                                    'class' => 'form-control'
                                ],
                                'clientOptions' => [
                                    'minDate' => \date('Y-m-d'),
                                    'maxDate' => \date('Y-m-d', strtotime('+30 days')),
                                    'changeMonth' => true,
                                    'changeYear' => true
                                ]
                            ])?>
                              <?php
                            echo $form->field($model, 'end_date')->widget(DatePicker::class, [
                                // 'dateFormat' => 'php:Y-m-d',
                                'options' => [
                                    'class' => 'form-control'
                                ],
                                'clientOptions' => [
                                    'minDate' => \date('Y-m-d'),
                                    'maxDate' => \date('Y-m-d', strtotime('+30 days')),
                                    'changeMonth' => true,
                                    'changeYear' => true
                                ]
                            ])?>
                               <?php echo $form->field($model, 'product_name')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'total_lives')->textInput()  ?>
                              <?php echo $form->field($model, 'sum_insured')->textInput(['maxlength' => 15])  ?>
                              <?php echo $form->field($model, 'basic_premium')->textInput(['maxlength' => 15])  ?>
                              <?php echo $form->field($model, 'stamp_duty')->textInput(['maxlength' => 10])  ?>
                     </div>
	<div class="col-md-6">
                  <?php echo $form->field($model, 'total_premium')->textInput(['maxlength' => 15])  ?>
                              <?php echo $form->field($model, 'agency_broker_code')->textInput(['maxlength' => 255]) ?>
                              <?php echo $form->field($model, 'agency_broker_name')->textInput(['maxlength' => 255])  ?>
                               <?php
                            echo $form->field($model, 'agent_mobile')
                                ->widget(PhoneInput::class, [
                                'jsOptions' => [
                                    'nationalMode' => false,
                                    'separateDialCode' => false,
                                    'autoPlaceholder' => 'on',
                                    'onlyCountries' => [
                                        'in'
                                    ]
                                ]
                            ])
                                ->label(true);
                            ?>
                              <?php echo $form->field($model, 'agent_email')->textInput(['maxlength' => 255])  ?>
                              <?php /* echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) */?>
                              <?php /* echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>         
       <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );?>
      </div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'group-health-policy-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>