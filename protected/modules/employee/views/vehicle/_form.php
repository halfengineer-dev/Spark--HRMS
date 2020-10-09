<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\select2\Select2;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Vehicle */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'id' => 'vehicle-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
<div class="col-md-9">
                              <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
                              <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
                              </div>
	<div class="col-md-3">
                              
                  <?php
                $data = User::listData(User::findActive()->andWhere([
                    '!=',
                    'role_id',
                    User::ROLE_ADMIN
                ])
                    ->orderBy('full_name ASC')
                    ->all());
                echo $form->field($model, 'user_id')->widget(Select2::classname(), [
                    'data' => $data,
                    'options' => [
                        'placeholder' => 'Select User ...'
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ]
                ]);

                ?>	
                  
                              <?php echo $form->field($model, 'vehicle_no')->textInput(['maxlength' => 256])  ?>
                              
    <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => ''])  ?>
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>        
      </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'vehicle-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>