<?php

use yii\helpers\Html;
use app\components\TActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Company */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php //echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
		/* 'layout' => 'horizontal', */
		                'id'	=> 'company-form',
						]);
?>





		<div class="row">
		 <div class="col-md-4">
		   <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
		 
		 </div>
		 <div class="col-md-4">
		  <?php echo $form->field($model, 'name')->textInput(['maxlength' => 256]) ?>
		 </div>
		 <div class="col-md-4"> <?php echo $form->field($model, 'address')->textInput(['maxlength' => 255]) ?></div>
		</div>
	 		


		
	 		


		 <?php /*echo $form->field($model, 'logo_file')->fileInput() */ ?>
	 		


		<div class="row">
		 
	 		</div>


		 <?php //echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	   <div class="form-group">
	    <div class="row">
		<div class="col-md-12 text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'company-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
