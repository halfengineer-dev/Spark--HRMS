<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Contact */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'contact-form',
						'options'=>[
				          	'class'=>'row'
				          ]
						]);
						
?>
<div class="col-md-6">
	<?php echo $form->field($model, 'name')->textInput(['maxlength' => 255]) ?>
	<?php echo $form->field($model, 'landline_no')->textInput(['maxlength' => 255]) ?>
	 <?php echo $form->field($model, 'mobile_no')->textInput(['maxlength' => 255])  ?>
	 <?php echo $form->field($model, 'email')->textInput(['maxlength' => 255]) ?>
</div>
<div class="col-md-6">
	<?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
	 <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>		
	<?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
</div>
<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'contact-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

    <?php TActiveForm::end(); ?>

</div>
