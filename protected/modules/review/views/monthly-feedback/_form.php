<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\MonthlyFeedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 'layout' => 'horizontal',
						'id'	=> 'monthly-feedback-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	<?php
 echo $form->field($model, 'skill')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>
		 	<?php
 echo $form->field($model, 'hardwork')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>

	<?php
 echo $form->field($model, 'performance')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>

	<?php
 echo $form->field($model, 'overall_rating')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>


		

	</div>
	<div class="col-md-6">

		
		 <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'department_id')->dropDownList($model->getDepartmentOptions(), ['prompt' => '']) ?>
	 			</div>

	
<div class ="col-md-12">
<?php echo  /*$form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );*/ $form->field($model, 'comment')->textarea(['rows' => 6]);  ?>
	 		

</div>

	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'monthly-feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
