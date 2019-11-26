<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Holiday */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
   //     'layout' => 'horizontal',
        'id' => 'holiday-form'
    ]);

    echo $form->errorSummary($model);
    ?>



<div class="col-md-6">

		 <?php

echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class, [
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
	 		


		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	 		


		 <?php echo $form->field($model, 'is_working')->checkbox()//$form->field($model, 'is_working')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 		
</div>
<div class="col-md-6">
			<div class="panel task-conclusion">
				<h3>Guidelines:</h3>
    			<div class="panel-body">
    				<ul>
    					<li>Mention day when the holiday occurs..</li>
            			<li>Mention title of holiday..</li>
            			<li>Mention whether the office is working or not..</li>
            			
            		</ul>
    			</div>
			</div>
			
			
			
			
			</div>

  <?php if(User::isAdmin()){?>	 <?php /*echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) */ ?>
	 <?php }?>		


		 <?php /*echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */ ?>
	 		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'holiday-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
