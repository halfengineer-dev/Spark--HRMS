<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use borales\extensions\phoneInput\PhoneInput;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Profile */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'profile-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
  <div class="col-md-12">
  	<?php
echo $form->errorSummary($model);
?>
  </div>

	<div class="col-md-6">
	<?php //echo $form->field($model, 'full_name')->textInput(['maxlength' => 128]) ?>
	 <?php echo $form->field($model, 'designation_id')->dropDownList($model->getDesignationOptions(), ['prompt' => '']) ?>
	
	 <?php
echo $form->field($model, 'job_description')->widget(app\components\TRichTextEditor::class, [
    'options' => [
        'rows' => 6
    ],
    'preset' => 'basic'
]); //
?>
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
	 <?php echo $form->field($model, 'profile_image',['enableClientValidation'=>true])->fileInput()  ?>
	 <div class="col-md-6">
	<?php

echo $form->field($model, 'contact_no')
    ->label(false)
    ->input('contact_no', [
    'placeholder' => 'Enter Phone Number',
    'maxlength' => 10
])
    ->widget(PhoneInput::className(), [
    'jsOptions' => [
        'separateDialCode' => true,
        'autoPlaceholder' => 'off',
        'initialCountry' => 'IN'
    ]
]);
?>
</div>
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
        // 'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
  <?php

echo $form->field($model, 'alternate_contact')
    ->label(false)
    ->input('alternate_contact', [
    'placeholder' => 'Enter Phone Number',
    'maxlength' => 10
])
    ->widget(PhoneInput::className(), [
    'jsOptions' => [
        'separateDialCode' => true,
        'autoPlaceholder' => 'off',
        'initialCountry' => 'IN'
    ]
]);
?>

	 		

<div class="row">
			<div class="col-sm-6"><?php echo $form->field($model, 'time_tracking_required')->checkbox() ?></div>
			<div class="col-sm-6"> <?php echo $form->field($model, 'working_in_night_shift')->checkbox()//$form->field($model, 'working_in_night_shift')->widget(kartik\widgets\SwitchInput::class,[]) */ ?>
	 	</div>
		</div>
		 
  <?php echo $form->field($model, 'working_hours')->dropDownList($model->getWorkingTypeOptions(), ['prompt' => ''])//->textInput(['maxlength' => 128]) ?>
<?php echo $form->field($model, 'resume_id')->dropDownList($model->getResumeOptions(), ['prompt' => ''])  ?>
<?php
echo $form->field($model, 'probation_till')->widget(yii\jui\DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
<?php
echo $form->field($model, 'probation_completed')->widget(yii\jui\DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
       
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
<?php /* echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
</div>
	<div class="form-group col-md-12 text-end">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'profile-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
