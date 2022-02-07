<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\overtime\models\Record */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'record-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
// echo $form->errorSummary($model);
?>
<div class="col-md-6">
<?php 
      if(Yii::$app->controller->action->id == 'update'){
          echo $form->field($model, 'title')->textInput(['maxlength' => 255]); }?>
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

                            <?= $form->field($model, 'description')->textarea(['rows' => 6]);?>
                            <?php if(User::isAdmin()){?>      
                        <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      				<?php }?> 
</div>
      <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
     
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'record-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>