<?php
use yii\helpers\Html;
use app\components\TActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Calendar */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
       'id' => 'calendar-form',
        'options'=>[
		 'class'=>'row'
		 ]
    ]);
    ?>
    <div class="col-md-6">
            <?php

echo $form->field($model, 'day_time')->widget(yii\jui\DatePicker::class, [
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
 <?php echo $form->field($model, 'event')->textInput(['maxlength' => 255]) ?>
            
 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
    </div>
    <div class="col-md-6">
         <?php echo $form->field($model, 'model_type')->textInput(['maxlength' => 255]) ?>
<?php echo $form->field($model, 'model_id')->textInput() ?>
            
 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
    </div>

<div class="form-group text-right col-md-12">
<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'calendar-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>


<?php TActiveForm::end(); ?>

</div>
