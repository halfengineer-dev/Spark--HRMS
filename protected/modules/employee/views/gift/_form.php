<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gift */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'gift-form',
    'options' => [
        'class' => 'row'
    ]
]);
?>
<div class="col-md-12">
<?php

echo $form->errorSummary($model);
?>
</div>
	<div class="col-md-9">
              <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '','disabled' => true]) ?>
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                              <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic', ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); ?>
                          </div>
	<div class="col-md-3">
                              <?php

                            echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
                                // 'dateFormat' => 'php:Y-m-d',
                                'options' => [
                                    'class' => 'form-control'
                                ],
                                'clientOptions' => [
                                    // 'minDate' => \date('Y-m-d'),
                                    'maxDate' => \date('Y-m-d'),
                                    'changeMonth' => true,
                                    'changeYear' => true
                                ]
                            ])?>
                          
                            
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>        
      </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'gift-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
<?php TActiveForm::end(); ?>
</div>