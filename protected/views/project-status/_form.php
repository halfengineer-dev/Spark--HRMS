<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\models\ProjectStatus */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'project-status-form'
    ]);
    ?>
<div class="col-md-6">	
		 <?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::className(), [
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
	 		


		 <?php echo  $form->field($model, 'release_info')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'release_info')->textarea(['rows' => 6]); ?>
	 		


		 <?php echo  $form->field($model, 'work_done')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_done')->textarea(['rows' => 6]); ?>
	 		


		 <?php /*echo  $form->field($model, 'work_pending')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_pending')->textarea(['rows' => 6]); */ ?>
	 		
		<?php echo $form->field($model, 'work_time')->widget(\pheme\jui\DateTimePicker::className(), ['timeOnly' => true]);?>

		 <?php /* echo $form->field($model, 'work_time')->widget(TimePicker::className(),[]) */ ?>
	 		

	</div>
	<div class="col-md-6">

		
		 <?php /*echo $form->field($model, 'rate')->textInput(['maxlength' => 255]) */ ?>
	 		


		 <?php //echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'revision_id')->dropDownList($model->getRevisionOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 			</div>




	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-status-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
