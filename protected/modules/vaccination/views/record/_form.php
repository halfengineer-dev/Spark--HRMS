<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\vaccination\models\Record */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'id' => 'record-form',
    'options' => [
        'class' => 'row'
    ]
]);
// echo $form->errorSummary($model);
?>
         <div class="col-md-6">
               <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '', 'disabled' => (isset(\Yii::$app->request->queryParams['id'])) ?? false]) ?>
                 <?php

                echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class, [
                    // 'dateFormat' => 'php:Y-m-d',
                    'options' => [
                        'class' => 'form-control'
                    ],
                    'clientOptions' => [
                        'maxDate' => date('Y-m-d'),
                        'changeMonth' => true,
                        'changeYear' => true
                    ]
                ])?>
                              <?php echo $form->field($model, 'dose_type_id')->dropDownList($model->getDoseTypeOptions(), ['prompt' => '']) ?>
                              <?php echo $form->field($model, 'vaccine_type_id')->dropDownList($model->getVaccineTypeOptions(), ['prompt' => '']) ?>
                     </div>
	<div class="col-md-6">
	 <?php echo $form->field($model, 'place')->textInput(['maxlength' => 128])  ?>
                  <?php

                echo $form->field($model, 'next_date')->widget(yii\jui\DatePicker::class, [
                    // 'dateFormat' => 'php:Y-m-d',
                    'options' => [
                        'class' => 'form-control'
                    ],
                    'clientOptions' => [
                        'changeMonth' => true,
                        'changeYear' => true
                    ]
                ])?>
                              <?php echo $form->field($model, 'certificate_file')->fileInput() ?>
                              <?php // echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>         </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'record-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>