<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use app\components\World;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Client */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'client-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	
		 <?php echo $form->field($model, 'name')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'email')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'phone')->textInput(['maxlength' => 32]) ?>
	 		


		 <?php echo $form->field($model, 'alternate_email')->textInput(['maxlength' => 255])  ?>
	 		


		 <?php echo $form->field($model, 'company_name')->textInput(['maxlength' => 512])  ?>
	 		

	</div>
	<div class="col-md-6">

		
		 <?php echo $form->field($model, 'skype_id')->textInput(['maxlength' => 128]) ?>
	 		


		 <?php echo $form->field($model, 'address')->textInput(['maxlength' => 128]) ?>
	 		


		 <?php echo $form->field($model, 'country')->dropDownList(World::countries(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
	 			</div>

	


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'client-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
