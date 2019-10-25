<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Attributes */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'attributes-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

		 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
		 
	
		 <?php echo $form->field($model, 'activities')->textInput(['maxlength' => 1024])  ?>
	 		


		 <?php echo $form->field($model, 'hobbies')->textInput(['maxlength' => 1024])  ?>
	 		


		 <?php echo $form->field($model, 'intrests')->textInput(['maxlength' => 1024])  ?>
	 		


		 <?php echo $form->field($model, 'positive_strenghts')->textInput(['maxlength' => 1024]) ?>
	 		


		 <?php echo $form->field($model, 'negative_strengths')->textInput(['maxlength' => 1024]) ?>
	 		

	</div>
	<div class="col-md-6">

		 <?php //echo $form->field($model, 'negative_strengths')->textInput(['maxlength' => 1024]) ?>
		 
	
	 	 <?php echo $form->field($model, 'achivements')->textInput(['maxlength' => 1024]) ?>


		 <?php echo $form->field($model, 'goal_in_life')->textInput(['maxlength' => 255])  ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'attributes-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
