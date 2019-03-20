<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use dosamigos\datepicker\DateRangePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\training\models\Session */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'session-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		
 <?php echo $form->field($model, 'department_id')->dropDownList($model->getDepartmentOptions(), ['prompt' => '']) ?>
<?php
        echo $form->field($model, 'date')->widget(\kartik\datetime\DateTimePicker::classname(), [
            'options' => [
                'placeholder' => 'Enter Session time ...',
                'readOnly' => true
            ],
            'convertFormat' => false,
            'pluginOptions' => [
                'autoclose' => true,
                'todayBtn' => true,
               // 'format' => 'dd-M-yyyy HH:ii P',
             //  'startDate' => date('Y-m-d H:i:s P'),
                'todayHighlight' => true            
            ]        
        ]);
        ?>
        	 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
		
	

	 		

		 <?php echo $form->field($model, 'room_id')->dropDownList($model->getRoomOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'trainer_id')->dropDownList($model->getTrainerOptions(), ['prompt' => '']) ?>
	 		

	</div>
	<div class="col-md-6">
 <?php echo  $form->field($model, 'agenda')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'agenda')->textarea(['rows' => 6]); ?>
	 		

		
		 <?php //echo  $form->field($model, 'notes')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'notes')->textarea(['rows' => 6]); */ ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


	
	 		


		
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'session-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
