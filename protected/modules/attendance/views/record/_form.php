<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Record */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'record-form',
						]);
						
						
echo $form->errorSummary($model);	
?>
<div class="col-md-6">
	<?php echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			//'minDate' => 0,
			'changeMonth' => true,'changeYear' => true ] ]) ?>
	 <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '']) ?>
	  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
	   <?php echo $form->field($model, 'is_verified')->checkbox() ?>
</div>
<div class="col-md-6">
	<div class="row">
		<div class="col-md-6">
			 <?php echo $form->field($model, 'in_time')->textInput(['maxlength' => 255]) ?>
		</div>
		<div class="col-md-6">
			<?php echo $form->field($model, 'out_time')->textInput(['maxlength' => 255]) ?>
		</div>
	</div>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>
	 <?php echo $form->field($model, 'total_working_hours')->textInput(['maxlength' => 255]) ?>
</div>

	 		

	 		

	 		
		


	 		


	 		

	 		

	 		

 <div class="form-group">
	<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'record-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
