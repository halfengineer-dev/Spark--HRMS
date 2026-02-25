<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use app\models\User;
use kartik\datetime\DateTimePicker;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Route */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_INLINE,
    'id' => 'route-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
		<div class="row">
			<div class="col-md-6">
                     <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
                    </div>
			<div class="col-md-6">
                     <?php echo $form->field($model, 'destination')->textInput(['maxlength' => 255]) ?>
                    </div>

		</div>
		<div class="row">
			<div class="col-md-6">
                     <?php
                    echo $form->field($model, 'departure_date')->widget(DateTimePicker::class, [
                        'options' => [
                            'placeholder' => 'Select date & time...'
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd hh:ii:ss',
                           // 'startDate' => date('Y-m-d'),
                            'endDate' => date('Y-m-d', strtotime('+30 days')),
                            'todayHighlight' => true
                        ]
                    ]);
                    ?>
                    </div>
			<div class="col-md-6">
                     <?php
                    echo $form->field($model, 'arrival_date')->widget(DateTimePicker::class, [
                        'options' => [
                            'placeholder' => 'Select date & time...'
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd hh:ii:ss',
                            //'startDate' => date('Y-m-d'),
                            'endDate' => date('Y-m-d', strtotime('+30 days')),
                            'todayHighlight' => true
                        ]
                    ]);
                    ?>
                    </div>

		</div>

		<div class="row">
			<div class="col-md-6">
                     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                    </div>
			<div class="col-md-6">
                     <?php echo $form->field($model, 'destination')->textInput(['maxlength' => 255]) ?>
                    </div>

		</div>

	</div>
	<div class="col-md-6">

		<div class="row">
			<div class="col-md-6">
                    <?php echo $form->field($model, 'mode')->dropDownList($model->getModeOptions(), ['prompt' => '']) ?> </div>
			<div class="col-md-6">
                      <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>        
                    </div>

		</div>
		  <?php echo  $form->field($model, 'purpose')->widget (TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); ?>
     
                              
                                    
               </div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'route-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>