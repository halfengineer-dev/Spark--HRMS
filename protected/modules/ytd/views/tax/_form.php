<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\ytd\models\Tax */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    //
    'id' => 'tax-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
// echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
                              <?php echo $form->field($model, 'taxable_amount')->textInput() ?>
                              <?php echo $form->field($model, 'apr')->textInput() ?>
                              <?php echo $form->field($model, 'jun')->textInput() ?>
                              <?php echo $form->field($model, 'aug')->textInput() ?>
                               <?php echo $form->field($model, 'oct')->textInput() ?>
                               <?php echo $form->field($model, 'dec')->textInput() ?>
                               <?php echo $form->field($model, 'feb')->textInput() ?>
                               <?php
                            if (User::isAdmin()) {
                                echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), [
                                    'prompt' => ''
                                ]);
                            }
                            ?> 
                     </div>
	<div class="col-md-6">
                        	<?php echo $form->field($model, 'year')->textInput(['maxlength' => 255]) ?>
                        	 <?php echo $form->field($model, 'total_tax')->textInput() ?>
                        	 <?php echo $form->field($model, 'may')->textInput() ?>
                        	 <?php echo $form->field($model, 'jul')->textInput() ?>
                 			 <?php echo $form->field($model, 'sep')->textInput() ?>
                              <?php echo $form->field($model, 'nov')->textInput() ?>
                              <?php echo $form->field($model, 'jan')->textInput() ?>
                              <?php echo $form->field($model, 'mar')->textInput() ?>
                              <?php // echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                                </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'tax-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>