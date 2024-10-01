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
        'id' => 'health-card-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    ?>
<div class="col-md-12">
	<?php echo $form->errorSummary($model);	?>
</div>
	<div class="col-md-6">
	 <?php echo $form->field($model, 'card')->textInput(['maxlength' => 255])  ?>
	<?php echo $form->field($model, 'company')->textInput(['maxlength' => 255])  ?>
	<?php echo $form->field($model, 'relation')->textInput(['maxlength' => 255])  ?>
	<?php echo $form->field($model, 'insured_name')->textInput(['maxlength' => 255])  ?>	
</div>
	<div class="col-md-6">
	 <?php

echo $form->field($model, 'expiring_on')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		
 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
</div>
	<div class="form-group col-md-12 text-end">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'health-card-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>


 <?php TActiveForm::end(); ?>

</div>
