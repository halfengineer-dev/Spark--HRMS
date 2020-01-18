<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\HealthCard */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'health-card-form',
						 'options'=>[
				             'class'=>'row'
				         ]
						]);
						
?>
   <div class="col-md-6 offset-md-3">
   	<?php						
echo $form->errorSummary($model);	
?>

 <?php echo $form->field($model, 'card')->textInput(['maxlength' => 255])  ?>
	 		
 <?php echo $form->field($model, 'company')->textInput(['maxlength' => 255])  ?>
	 		
 <?php echo $form->field($model, 'expiring_on')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			//'minDate' => 0,
			'changeMonth' => true,'changeYear' => true ] ])  ?>
	 		
 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
	 		
 <div class="form-group">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'health-card-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
   	</div>

 <?php TActiveForm::end(); ?>

</div>
