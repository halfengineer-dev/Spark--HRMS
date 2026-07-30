<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Relieve */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'relieve-form',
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

	<div class="col-md-9">
 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 128]) ?>
 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
 <?php echo  $form->field($model, 'reason')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'reason')->textarea(['rows' => 6]); ?>
	 		
	 		
		 <?php echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'conclusion')->textarea(['rows' => 6]); ?>
</div>
	<div class="col-md-3">
    	
    	 <?php

    echo $form->field($model, 'submit_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d', strtotime('-30 days')),
            'maxDate' => date('Y-m-d', strtotime('+30 days')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
    			
    		 <?php

    echo $form->field($model, 'last_working_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d', strtotime('-30 days')),
            'maxDate' => date('Y-m-d', strtotime('+60 days')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
     <?php

    echo $form->field($model, 'settlement_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d', strtotime('+3 months')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
    	 		
     <?php echo $form->field($model, 'settlement_amount')->textInput(['maxlength' => 128]) ?>
     <?php echo $form->field($model, 'settlement_mode')->textInput(['maxlength' => 128]) ?>
    	 <?php echo $form->field($model, 'reference_no')->textInput(['maxlength' => 128]) ?>
     <?php /*echo $form->field($model, 'clearance_list')->widget(kartik\widgets\Select2::class,['data' => array_merge(['' => ''], $model->$attribute),]) */ ?>
    <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
    <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
    	 <?php }?>		
</div>

	<div class="form-group col-md-12 text-end">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'relieve-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
 <?php TActiveForm::end(); ?>

</div>
