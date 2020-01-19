<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Fitness */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'fitness-form',
						 'options'=>[
				             'class'=>'row'
				         ]
						]);
						
?>
<div class="col-md-12">
	<?php					
echo $form->errorSummary($model);	
?>
</div>
<div class="col-md-6">

		 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
		<?php echo $form->field($model, 'allergic_to')->textInput(['maxlength' => 255])  ?>
	 	<?php echo $form->field($model, 'bp')->textInput(['maxlength' => 255])  ?>
	 	 <?php echo $form->field($model, 'sugar')->textInput(['maxlength' => 255])  ?>
		 <?php echo $form->field($model, 'blood_group')->dropDownList($model->getBloodOptions(), ['prompt' => ' ---SELECT--- '])  ?>
	 	<?php echo $form->field($model, 'eyesight_left')->textInput(['maxlength' => 255])  ?>
</div>
	<div class="col-md-6">

		 <?php echo $form->field($model, 'eyesight_right')->textInput(['maxlength' => 255])  ?>
		<?php echo $form->field($model, 'disability')->textInput(['maxlength' => 255])  ?>
	 	 <?php echo $form->field($model, 'major_illness')->textInput(['maxlength' => 255])  ?>
	 	 <?php /* echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
	 		
		<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
		 <?php }?>		
		<?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
</div>
 <div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'fitness-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
