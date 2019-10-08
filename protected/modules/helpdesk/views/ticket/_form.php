<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'ticket-form'
    ]);

    // echo $form->errorSummary($model);
    ?>
<div class="col-md-9">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	 		


		 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
	 
	 
	 
		 <?php /*echo $form->field($model, 'conclusion')->textInput(['maxlength' => 256]) */ ?>
	 		

	</div>
	<div class="col-md-3">
	
	    <?php echo $form->field($model, 'helpdesk_id')->dropDownList($model->getHelpdeskOptions(), ['prompt' => '', 'disabled' => true]) ?>

		
		 <?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions(), ['prompt' => '']) ?>
	 		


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

echo $form->field($model, 'estimated_time')->widget(TimePicker::classname(), [
    'options' => [
        'placeholder' => 'Enter estimated time...'
    ],
    'pluginOptions' => [
        'format' => 'HH:ii',
        'autoclose' => true,
        'showMeridian' => false,
        'defaultTime' => '00:30'
    ]
]);
?>
	 		 <?php 
/*
       * echo $form->field($model, 'actual_time')->widget(TimePicker::classname(), [
       * 'options' => [
       * 'placeholder' => 'Enter actual time...'
       * ],
       * 'pluginOptions' => [
       * 'format' => 'HH:ii',
       * 'autoclose' => true,
       * 'showMeridian' => false,
       * // 'defaultTime' => '00:30'
       * ]
       * ]);
       */
    ?>
	 		<?php //echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions(), ['prompt' => '']) ?>
		 
		 
		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '---SELECT---']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>	
	 
	 			</div>
	<div class="form-group">
		<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
