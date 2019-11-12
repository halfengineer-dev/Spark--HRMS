<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Warning */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'warning-form',
						]);
						
						
echo $form->errorSummary($model);	
?>
<div class="col-md-9">

         <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
	 		
	 		
		

		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	 		


		 <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
	 		

</div>
<div class="col-md-3">
     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
		 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>		

</div>
		 <?php /*echo  $form->field($model, 'remark')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'remark')->textarea(['rows' => 6]); */ ?>
	 		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'warning-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
