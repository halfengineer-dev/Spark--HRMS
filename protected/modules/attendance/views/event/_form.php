<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Event */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
    <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'event-form',
        'options'=>[
          'class'=>'row'
           ]
    ]);
?>
<div class="col-md-12">
    <?php
    echo $form->errorSummary($model);
    ?>
</div>

<div class="col-md-6">
	<?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 <?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d', strtotime('+30 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>
</div>
	<div class="col-md-6">
	<?php echo $form->field($model, 'machine_event_id')->dropDownList($model->getMachineEventOptions()) ?>
	 <?php
echo $form->field($model, 'time')->widget(TimePicker::classname(), [
    'options' => [
        'placeholder' => 'Enter time'
    ],
    'pluginOptions' => [
        'format' => 'HH:ii',
        'autoclose' => true,
        'showMeridian' => false
    ]
]);
?> 
    <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '']) ?>
</div>
	<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'event-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
