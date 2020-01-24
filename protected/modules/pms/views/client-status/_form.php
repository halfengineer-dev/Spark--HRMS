<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ClientStatus */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
        <?php echo strtoupper(Yii::$app->controller->action->id); ?>
   </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
     'id' => 'client-status-form',
        'options'=>[
             'class'=>'row'
         ]
    ]);
 ?>
 <div class="col-md-9">
        <?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-M-D'),
        'changeMonth' => true,
        'changeYear' => true,
        'disabled' =>true
    ]
])?>
 <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
 </div>
  <div class="col-md-3">
      <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','disabled'=>'disabled']) ?>

<?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
     <?php }?>  
  </div>
<div class="form-group text-right col-md-12">
    <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'client-status-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>



    <?php TActiveForm::end(); ?>

</div>
