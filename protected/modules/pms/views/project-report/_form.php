<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectReport */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    //
    'id' => 'project-report-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                              <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
                              <?php echo  $form->field($model, 'learnings')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'learnings')->textarea(['rows' => 6]); ?>
                              
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>                        
                     </div>
	<div class="col-md-6">
                <?php /*echo  $form->field($model, 'demo_links')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'demo_links')->textarea(['rows' => 6]); */ ?>
                <?php /*echo  $form->field($model, 'performance')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'performance')->textarea(['rows' => 6]); */ ?>
                 <?php echo $form->field($model, 'show_in_portfolio')->checkbox()//$form->field($model, 'show_in_portfolio')->widget(kartik\widgets\SwitchInput::class,[]) ?>
                 <?php echo $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 4],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6])  ?>
                              <?php echo $form->field($model, 'next_action')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 4],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6])?>
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                              <?php echo $form->field($model, 'current_status_id')->dropDownList($model->getCurrentStatusOptions(), ['prompt' => '']) ?>
                              <?php // echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '']) ?>
               </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-report-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>