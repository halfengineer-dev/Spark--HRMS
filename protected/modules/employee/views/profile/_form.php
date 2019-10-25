<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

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
        //'layout' => 'horizontal',
        'id' => 'profile-form'
    ]);
    
    //echo $form->errorSummary($model);
    ?>





<div class="col-md-6">

	
		 <?php echo $form->field($model, 'full_name')->textInput(['maxlength' => 128]) ?>
	 		


		 <?php echo $form->field($model, 'designation_id')->dropDownList($model->getDesignationOptions(), ['prompt' => '']) ?>
	 		


		 <?php

echo $form->field($model, 'job_description')->textarea([
    'rows' => 6
]); 



// $form->field($model, 'job_description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); // ?>
	 		


		 <?php

echo $form->field($model, 'joining_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d', strtotime('-30 days')),
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		


		 <?php echo $form->field($model, 'emp_code')->textInput(['maxlength' => 32])  ?>
	 		


		 <?php echo $form->field($model, 'profile_image')->fileInput()  ?>
	 		


		 <?php echo $form->field($model, 'contact_no')->textInput(['maxlength' => 20]) ?>
	 		


		 <?php echo $form->field($model, 'private_email')->textInput(['maxlength' => 255])  ?>
	 		


		 <?php

echo $form->field($model, 'date_of_birth')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d', strtotime('-60 years')),
        'maxDate' => date('Y-m-d', strtotime('-20 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		


	 		

	</div>
	<div class="col-md-6">



		 <?php echo $form->field($model, 'gender_type_id')->dropDownList($model->getGenderTypeOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'matrial_type_id')->dropDownList($model->getMatrialTypeOptions(), ['prompt' => '']) ?>
		 
		 
		
		 <?php echo $form->field($model, 'notice_period_days')->textInput() ?>
	 		


		 <?php

echo $form->field($model, 'exit_date')->widget(yii\jui\DatePicker::class, [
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
	 		


		 <?php echo $form->field($model, 'alternate_contact')->textInput(['maxlength' => 20])  ?>
	 		

<div class="row">
	<div class="col-sm-6"><?php echo $form->field($model, 'time_tracking_required')->checkbox() ?></div>
	<div class="col-sm-6"> <?php echo $form->field($model, 'working_in_night_shift')->checkbox()//$form->field($model, 'working_in_night_shift')->widget(kartik\widgets\SwitchInput::class,[]) */ ?>
	 	</div>
</div>
		 
	 		


			


		   <?php echo $form->field($model, 'working_hours')->dropDownList($model->getWorkingTypeOptions(), ['prompt' => ''])//->textInput(['maxlength' => 128]) ?>
	 		


		 <?php /*echo $form->field($model, 'resume_id')->dropDownList($model->getResumeOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php /* echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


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
