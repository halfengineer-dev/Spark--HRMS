<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\payroll\models\SalarySlip */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'salary-slip-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php /*echo $form->field($model, 'month')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d',strtotime('+30 days')),
			'changeMonth' => true,'changeYear' => true ] ]) */ ?>
	 		


		 <?php echo $form->field($model, 'total_days')->textInput(['maxlength' => 2]) ?>
	 		


		 <?php echo $form->field($model, 'working_days')->textInput(['maxlength' => 2]) ?>
	 		


		 <?php echo $form->field($model, 'take_home')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'gross')->textInput() ?>
	 		


		 <?php /*echo $form->field($model, 'pf')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'esi')->textInput() */ ?>
	 		

	</div>
	<div class="col-md-6">

		
		 <?php /*echo $form->field($model, 'tds')->textInput() */ ?>
	 		


		 <?php /*echo $form->field($model, 'extra')->textInput() */ ?>
	 		


		 <?php echo $form->field($model, 'deductions')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'salary-slip-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
