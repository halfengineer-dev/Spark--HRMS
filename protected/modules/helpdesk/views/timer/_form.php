<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Timer */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        //'layout' => 'horizontal',
        'id' => 'timer-form',
        'options'=>[
            'class'=>'row'
        ]
    ]);
?>
<div class="col-md-6 offset-md-3">
<?php
    echo $form->errorSummary($model);
    ?>
	 <?php echo $form->field($model, 'work_time')->textInput() ?>
	<?php echo $form->field($model, 'helpdesk_id')->dropDownList($model->getTicketOptions(), ['prompt' => '']) ?>
	 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		
        <?php

        echo $form->field($model, 'stopped_on')->widget(yii\jui\DatePicker::class, [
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
	 	 <div class="form-group text-center">
		 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'timer-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
</div>
	 <?php TActiveForm::end(); ?>

</div>
