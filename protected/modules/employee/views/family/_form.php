<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Family */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 //'layout' => 'horizontal',
						'id'	=> 'family-form',
						]);
						
						
echo $form->errorSummary($model);	
?>

<div class="col-md-6">
         <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>


		 <?php echo $form->field($model, 'full_name')->textInput(['maxlength' => 255]) ?>
	 		


		<?php echo $form->field($model, 'relation')->dropDownList($model->getRelationOptions()) ?>
	 		


		 <?php echo $form->field($model, 'contact')->textInput(['maxlength' => 128])  ?>
	 		
</div>
<div class="col-md-6">

		 <?php echo $form->field($model, 'address')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'emergency')->checkbox()//$form->field($model, 'emergency')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
	 		
</div>

	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'family-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
