<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Bond */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'bond-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
echo $form->errorSummary($model);
?>
	<div class="col-md-6">
	
         <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '','disabled' => true]) ?>
       
       <?php  echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
       
       <?php echo $form->field($model, 'cheque_no')->textInput(['maxlength' => 128]); ?>
       
        <?php if(User::isAdmin()){?>      
        		<?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
        <?php }?>   
       
         <?php // echo  $form->field($model, 'terms')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'terms')->textarea(['rows' => 6]);  ?>
    
   </div>
   <div class="col-md-4">
         <?php echo $form->field($model, 'amount')->textInput(['maxlength' => 128]) ?>
         
         <?php
                echo $form->field($model, 'valid_till')->widget(yii\jui\DatePicker::class, [
                     // 'dateFormat' => 'php:Y-m-d',
                     'options' => [
                         'class' => 'form-control'
                      ],
                      'clientOptions' => [
                      'minDate' => date('Y-m-d'),
                      'changeMonth' => true,
                      'changeYear' => true
                      ]
                 ])?>
                 
          <?php echo $form->field($model, 'document_file')->fileInput() ?>

   </div>
  
    <?php

    if (! $model->isNewRecord){ ?> 
     <div class="col-md-10">
     <?php 
    echo $form->field($model, 'terms')->widget(app\components\TRichTextEditor::className(), [
        'options' => [
            'rows' => 6
        ],
        'preset' => 'basic'
    ]); ?>
     </div>
   <?php  } ?>
   
   <div class="col-md-12 text-right">
   
    	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'bond-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   
   <?php TActiveForm::end(); ?>
