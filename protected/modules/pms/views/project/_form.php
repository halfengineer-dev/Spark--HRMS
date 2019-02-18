<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Project */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'project-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-9">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 128]) ?>
	 		


		 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
	 		






		 <?php /*echo $form->field($model, 'actual_start_date')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			//'minDate' => 0,
			'changeMonth' => true,'changeYear' => true ] ]) */ ?>
	 		


		 <?php /*echo $form->field($model, 'actual_end_date')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			//'minDate' => 0,
			'changeMonth' => true,'changeYear' => true ] ]) */ ?>
	 		

	</div>
	<div class="col-md-3">
			 <?php echo $form->field($model, 'client_id')->dropDownList($model->getClientOptions(), ['prompt' => ''])  ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => ''])  ?>
	 		


		 <?php echo $form->field($model, 'is_public')->checkbox()  ?>
	 		


		 <?php echo $form->field($model, 'is_archived')->checkbox()//$form->field($model, 'is_archived')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		
	
		 <?php echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			//'minDate' => 0,
			'changeMonth' => true,'changeYear' => true ] ])  ?>
	 		


		 <?php echo $form->field($model, 'planned_end_date')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			//'minDate' => 0,
			'changeMonth' => true,'changeYear' => true ] ])  ?>
	 		

		
		 <?php /*echo $form->field($model, 'lead_id')->dropDownList($model->getLeadOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php /*echo $form->field($model, 'old_project_id')->dropDownList($model->getOldProjectOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php /*echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'conclusion')->textarea(['rows' => 6]); */ ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
	 		


		 <?php /*echo $form->field($model, 'progress_id')->dropDownList($model->getProgressOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php /*echo $form->field($model, 'avg_rate')->textInput(['maxlength' => 255]) */ ?>
	 		


		 <?php /*echo $form->field($model, 'total_time')->textInput(['maxlength' => 255]) */ ?>
	 		


		 <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) ?>
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
