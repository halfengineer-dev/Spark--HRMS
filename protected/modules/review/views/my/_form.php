<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\My */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'my-form'
						]);
?>
<div class="row">
<div class="col-md-12">
<?php			
echo $form->errorSummary($model);	
?></div>
</div>
<div class="row">
	<div class="col-lg-3">
		<?php echo $form->field($model,'performance')->dropDownList($model->getPerformanceOptions(), ['prompt' => '']) ?>
	</div>
	<div class="col-lg-3">
		<?php echo $form->field($model,'workload')->dropDownList($model->getWorkLoadOptions(), ['prompt' => '']) ?>
	</div>
	<div class="col-lg-3">
		<?php echo $form->field($model,'training_ability')->dropDownList($model->getTrainingAbilityOptions(), ['prompt' => '']) ?>
	</div>	
	<div class="col-lg-3">
		 <?php echo $form->field($model,'attitude')->dropDownList($model->getAttitudeOptions(), ['prompt' => '']) ?>
	</div>
	<div class="col-lg-3">
		<?php echo $form->field($model,'communication')->dropDownList($model->getCommunicationOptions(), ['prompt' => '']) ?>
	</div>
	<div class="col-lg-3">
		 <?php echo $form->field($model,'punctuality')->dropDownList($model->getPunctualityOptions(), ['prompt' => '']) ?>
	</div>
	<div class="col-lg-3">
		 <?php echo $form->field($model,'manegerial_ability')->dropDownList($model->getManegerialAbilityOptions(), ['prompt' => '']) ?>
	</div>

</div>

<div class="row">
	<div class="col-lg-4">
		<?php echo $form->field($model, 'training_required')->textarea(['rows' => 6]);   ?>
	</div>
	<div class="col-lg-4">
		 <?php echo   $form->field($model, 'new_skill')->textarea(['rows' => 6]); ?>
	</div>
	<div class="col-lg-4">
		 <?php echo  $form->field($model, 'proactive_action')->textarea(['rows' => 6]); ?>
	</div>
	<div class="col-lg-4">
		 <?php echo  $form->field($model, 'others')->textarea(['rows' => 6]);  ?>
	</div>
	<div class="col-lg-4">
	 <?php echo  $form->field($model, 'manager_review')->textarea(['rows' => 6]);  ?>
	</div>
	<div class="col-lg-4">
		<?php echo  $form->field($model, 'suggestion')->textarea(['rows' => 6]);  ?>
	</div>
	<div class="col-lg-4">
		<?php echo   $form->field($model, 'data')->textarea(['rows' => 6]); ?>
	</div>
	<div class="col-lg-4">
		<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>
	</div>
</div>
<div class="row">
<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'my-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    </div>
<?php TActiveForm::end(); ?>

</div>
