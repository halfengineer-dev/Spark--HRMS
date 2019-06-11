<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'project-status-form'
    ]);

  echo $form->errorSummary($model);

	?>
  





<div class="col-md-6">

	 <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '', 'disabled' => true]) ?>
	 
	 <?php echo  $form->field($model, 'work_done')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_done')->textarea(['rows' => 6]); ?>
	 	 
     <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>
		 
     <?php //echo  $form->field($model, 'release_info')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'release_info')->textarea(['rows' => 6]); ?>
	 		
	</div>
	<div class="col-md-6">

		<?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
            // 'dateFormat' => 'php:Y-m-d',
            'options' => [
                'class' => 'form-control',
                
            ],
            'clientOptions' => [
                // 'minDate' => 0,
               
                'changeMonth' => false,
                'changeYear' => false
            ]
        ])?>
	 		
	   <?php
        echo $form->field($model, 'work_time')->widget(TimePicker::className(), [
            'pluginOptions' => [
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => true,
                'showMeridian' => false,
                'autoclose' => true,
                'startDate' => date('Y-m-d')
            ]
        ]);
        ?>  
	   <?php echo  $form->field($model, 'work_pending')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_pending')->textarea(['rows' => 6]); */ ?>
	   
	   <?php /*echo $form->field($model, 'rate')->textInput(['maxlength' => 255]) */ ?>
	 		
		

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
