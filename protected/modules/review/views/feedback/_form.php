<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Feedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'feedback-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	
		 <?php echo $form->field($model, 'month_year')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d',strtotime('+30 days')),
			'changeMonth' => true,'changeYear' => true ] ]) ?>
	 		


		 <?php /*echo  $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comment')->textarea(['rows' => 6]); */ ?>
	 		


		 <?php /*echo $form->field($model, 'performance')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'skill')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'hardwork')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'workload')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'training_ability')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'attitude')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'communication')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'punctuality')->textInput() */ ?>
	 		

	</div>
	<div class="col-md-6">

		
		 <?php /*echo $form->field($model, 'manegerial_ability')->textInput() */ ?>
	 		


		 <?php /*echo  $form->field($model, 'others')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'others')->textarea(['rows' => 6]); */ ?>
	 		


		 <?php /*echo  $form->field($model, 'training_required')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'training_required')->textarea(['rows' => 6]); */ ?>
	 		


		 <?php /*echo  $form->field($model, 'data')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'data')->textarea(['rows' => 6]); */ ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'goal_id')->dropDownList($model->getGoalOptions(), ['prompt' => '']) ?>
	 		


		 <?php /*echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php /*echo $form->field($model, 'department_id')->dropDownList($model->getDepartmentOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php echo $form->field($model, 'rating')->textInput() ?>
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
