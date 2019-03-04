<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'agreement-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
	 		


		 <?php echo $form->field($model, 'is_scope')->checkbox()//$form->field($model, 'is_scope')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_terms')->checkbox()//$form->field($model, 'is_terms')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_confidential')->checkbox()//$form->field($model, 'is_confidential')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_warranty')->checkbox()//$form->field($model, 'is_warranty')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_liability')->checkbox()//$form->field($model, 'is_liability')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_parties')->checkbox()//$form->field($model, 'is_parties')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_mediation')->checkbox()//$form->field($model, 'is_mediation')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		

	</div>
	<div class="col-md-6">

		
		 <?php echo $form->field($model, 'is_miscellaneous')->checkbox()//$form->field($model, 'is_miscellaneous')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_payment')->checkbox()//$form->field($model, 'is_payment')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_task')->checkbox()//$form->field($model, 'is_task')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


		 <?php echo $form->field($model, 'is_deliverable')->checkbox()//$form->field($model, 'is_deliverable')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php /*echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) */ ?>
	 <?php }?>		


		 <?php /*echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php /*echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '']) */ ?>
	 		


		 <?php echo $form->field($model, 'client_id')->dropDownList($model->getClientOptions(), ['prompt' => '']) ?>
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'agreement-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
