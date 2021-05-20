<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Record */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'record-form'
]);
echo $form->errorSummary($model);
?>

<div class="col-md-12">
		<div class="row">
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
                 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
                              
         </div>

			<div class="col-md-6">
            <?php
            echo $form->field($model, 'start_time')->widget(\kartik\datetime\DateTimePicker::classname(), [
                'options' => [
                    'placeholder' => 'Enter Start time ...',
                    'readOnly' => true
                ],
                'convertFormat' => false,
                'pluginOptions' => [
                    'autoclose' => true,
                    'todayBtn' => true,
                    'startDate' => date('Y-m-d'),
                    'endDate' => date('Y-m-d', strtotime('+30 days')),
                    'todayHighlight' => true
                ]
            ]);
            ?>
                <?php

                            echo $form->field($model, 'end_time')->widget(\kartik\datetime\DateTimePicker::classname(), [
                                'options' => [
                                    'placeholder' => 'Enter End time ...',
                                    'readOnly' => true
                                ],
                                'convertFormat' => false,
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'todayBtn' => true,
                                    'startDate' => date('Y-m-d'),
                                    'endDate' => date('Y-m-d', strtotime('+30 days')),
                                    'todayHighlight' => true
                                ]
                            ]);
                            ?>
                            
                             <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>      
                              </div>
			<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'record-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
	</div>