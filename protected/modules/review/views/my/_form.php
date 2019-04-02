<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\My */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'my-form',
						]);
						
						
echo $form->errorSummary($model);	
?>


	<div class="col-md-6">

		
		<?php echo $form->field($model, 'training_required')->textarea(['rows' => 6]); /* $form->field($model, 'training_required')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );*/  ?>
	 	

		 <?php echo   $form->field($model, 'new_skill')->textarea(['rows' => 6]); /* $form->field($model, 'new_skill')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */?>
	 		


		 <?php echo  $form->field($model, 'proactive_action')->textarea(['rows' => 6]); /* $form->field($model, 'proactive_action')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ ?>
	 		
 	 <?php echo  $form->field($model, 'others')->textarea(['rows' => 6]);  /*$form->field($model, 'others')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );*/ ?>
	 		

 

		 <?php echo  $form->field($model, 'manager_review')->textarea(['rows' => 6]);  /* $form->field($model, 'manager_review')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */?>
	 		


		 <?php echo  $form->field($model, 'suggestion')->textarea(['rows' => 6]); /* $form->field($model, 'suggestion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); */ ?>
	 		
<?php echo   $form->field($model, 'data')->textarea(['rows' => 6]);  /*$form->field($model, 'data')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );*/ ?>
	 		


	

		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


		
	 			</div>



<div class="col-md-6">

		<?php
 echo $form->field($model, 'performance')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>
		
		<?php
 echo $form->field($model, 'workload')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>
				<?php
 echo $form->field($model, 'training_ability')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>

			<?php
 echo $form->field($model, 'attitude')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>
		 
	<?php
 echo $form->field($model, 'communication')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);
	 ?>
		 <?php
 echo $form->field($model, 'punctuality')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);	
?>

		  <?php
 echo $form->field($model, 'manegerial_ability')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
   
 ]);	
?>	

<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		

 <?php //echo $form->field($model, 'goal_id')->dropDownList($model->getGoalOptions(), ['prompt' => '']) ?>
	
		 	

	</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'my-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
