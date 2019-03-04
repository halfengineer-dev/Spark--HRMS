<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Profile */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'profile-form'
    ]);
    
    echo $form->errorSummary($model);
    ?>


<div class="col-md-6">

	
		 <?php echo $form->field($model, 'full_name')->textInput(['maxlength' => 128]) ?>
	 		

		 <?php echo $form->field($model, 'offered_designation')->textInput(['maxlength' => 128])  ?>
	 		

		 <?php echo  $form->field($model, 'job_description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'job_description')->textarea(['rows' => 6]); ?>

		 <?php

echo $form->field($model, 'joining_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		


		 <?php echo $form->field($model, 'emp_code')->textInput(['maxlength' => 20]) ?>
	 		


		 <?php echo $form->field($model, 'profile_image')->textInput(['maxlength' => 255])  ?>
	 		


		 <?php echo $form->field($model, 'contact_no')->textInput(['maxlength' => 20]) ?>
	 		


		 <?php echo $form->field($model, 'private_email')->textInput(['maxlength' => 255])  ?>
	 		


		 <?php

echo $form->field($model, 'date_of_birth')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d', strtotime("-50 years")),
        'maxDate' => date('Y-m-d', strtotime("-18 years")),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		


		 <?php echo $form->field($model, 'gender_type_id')->dropDownList($model->getGenderTypeOptions(), ['prompt' => '']) ?>
	 		

	</div>
	<div class="col-md-6">

		
		 <?php echo $form->field($model, 'matrial_state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'notice_period_days')->textInput() ?>
	 		


		 <?php
/*
 * echo $form->field($model, 'exit_date')->widget(yii\jui\DatePicker::class,
 * [
 * //'dateFormat' => 'php:Y-m-d',
 * 'options' => [ 'class' => 'form-control' ],
 * 'clientOptions' =>
 * [
 * //'minDate' => 0,
 * 'changeMonth' => true,'changeYear' => true ] ])
 */
?>
	 		


		 <?php echo $form->field($model, 'alternate_contact')->textInput(['maxlength' => 20])  ?>
	 		


		 <?php echo $form->field($model, 'time_tracking_required')->checkbox() ?>
	 		


		 <?php echo $form->field($model, 'in_night_shift')->checkbox()//$form->field($model, 'in_night_shift')->widget(kartik\widgets\SwitchInput::class,[]) */ ?>
	 		


		 <?php echo $form->field($model, 'working_hours')->textInput(['maxlength' => 128]) ?>
	 		


		 <?php /*echo $form->field($model, 'resume_id')->dropDownList($model->getResumeOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
	 			</div>




	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'profile-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
