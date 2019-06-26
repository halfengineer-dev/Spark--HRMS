<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'goal-form',
        'class' => 'row'
    ]);
    
    echo $form->errorSummary($model);
    ?>





<div class="col-md-offset-3 col-md-6 ">
		 <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '','disabled' => 'disabled']) ?>
		 
		  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>

		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>

		 <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) ?>
            <div class="row">
            <div class="col-md-6">
            	 <?php
            
            echo $form->field($model, 'start_date')->widget(yii\jui\DatePicker::class, [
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
            	 	
            </div>
            <div class="col-md-6">
            	 				 <?php
                
                echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class, [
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
            </div>
            </div>
           </div>
	<div class="form-group row">
		<div
			class="col-md-offset-3 col-md-6 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'goal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
