<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use app\models\Department;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        //'layout' => 'horizontal',
        'id' => 'user-form',
         'options' => [
        'class' => 'row'
    ],
    ]);
    ?>
	

<?= $form->errorSummary($model); ?>


<div class="col-md-6">
	
			
		 <?php echo $form->field($model, 'full_name')->textInput(['maxlength' => 256]) ?>

	 		

		
		 <?php echo $form->field($model, 'email')->textInput(['maxlength' => 255]) ?>

	 	 <?php echo $form->field($model, 'type_id')->dropDownList($model->getDepartmentOptions())->label('Department') ?>	
 	
		
		 <?php //echo $form->field($model, 'password')->passwordInput(['maxlength' => 128]) ?>

	 		

		
		 <?php
// echo $form->field($model, 'date_of_birth')->widget(yii\jui\DatePicker::class,
([
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>

	 		

		
		 <?php //echo $form->field($model, 'gender')->textInput() ?>

	 		

		
		 <?php //echo $form->field($model, 'about_me')->textInput(['maxlength' => 255]) ?>

	 		

		
		 <?php //echo $form->field($model, 'contact_no')->textInput(['maxlength' => 255]) ?>

	 		

		
		 <?php //echo $form->field($model, 'address')->textInput(['maxlength' => 512]) ?>

	 		

		
		 <?php //echo $form->field($model, 'latitude')->textInput(['maxlength' => 512]) ?>

	 		

		
		 <?php //echo $form->field($model, 'longitude')->textInput(['maxlength' => 512]) ?>

	 		

		
		 <?php //echo $form->field($model, 'city')->textInput(['maxlength' => 255]) ?>

	 		

		
		 <?php //echo $form->field($model, 'country')->textInput(['maxlength' => 255]) ?>

	 		

		
		 <?php //echo $form->field($model, 'zipcode')->textInput(['maxlength' => 255]) ?>

	 		

	</div>
	<div class="col-md-6">

				
		 <?php //echo $form->field($model, 'language')->textInput(['maxlength' => 255]) ?>

	 		

		
		 <?php echo $form->field($model, 'profile_file')->fileInput() ?>

	 		

		
		 <?php //echo $form->field($model, 'tos')->textInput() ?>

	 		

		
		 <?php //echo $form->field($model, 'role_id')->textInput() ?>
		 
		 <?php if (User::isManager()){?>
	 		
	 		<?php echo $form->field($model, 'role_id')->dropDownList($model->getRoleOptions(), ['prompt' => '']) ?>
	 		
		    <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
		    
		<?php }?>
	 		

		
		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>

	 		

		
		 <?php
// echo $form->field($model, 'last_visit_time')->widget(yii\jui\DatePicker::class,
[
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
]?>

	 		

		
		 <?php
// echo $form->field($model, 'last_action_time')->widget(yii\jui\DatePicker::class,
[
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
]?>

	 		

		
		 <?php
// echo $form->field($model, 'last_password_change')->widget(yii\jui\DatePicker::class,
[
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
]?>

	 		

		
		 <?php //echo $form->field($model, 'login_error_count')->textInput() ?>

	 		

		
		 <?php //echo $form->field($model, 'activation_key')->textInput(['maxlength' => 128]) ?>

	 		

		
		 <?php //echo $form->field($model, 'timezone')->textInput(['maxlength' => 255]) ?>

	 			</div>




	<div class="form-group">
		<div
			class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'user-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
