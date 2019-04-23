<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'goal-form'
    ]);
    
    echo $form->errorSummary($model);
    ?>





<div class="col-md-8">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


	
	 		


		 <?php echo  /* $form->field($model, 'primary_targets')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ $form->field($model, 'primary_targets')->textarea(['rows' => 6]); ?>
	 		


		 <?php echo  /* $form->field($model, 'secondary_targets')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ $form->field($model, 'secondary_targets')->textarea(['rows' => 6]); ?>
	 		


		 <?php echo  /*$form->field($model, 'other_targets')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */$form->field($model, 'other_targets')->textarea(['rows' => 6]); ?>
	 		

	</div>
	<div class="col-md-4">

			 <?php
    
    echo $form->field($model, 'start_date')->widget(yii\jui\DatePicker::class, [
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
	 		


		 <?php

echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class, [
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
		
	 		
 <?php
echo $form->field($model, 'final_rating')->widget(RangeInput::classname(), [
    'options' => [
        'placeholder' => '(0 - 10)'
    ],
    'html5Container' => [
        'style' => '90%'
    ],
    'html5Options' => [
        'min' => 0,
        'max' => 10
    ]

]);
?>

		 <?php /*echo  $form->field($model, 'comments')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comments')->textarea(['rows' => 6]); */ ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '']) ?>
	 			</div>




	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'goal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
