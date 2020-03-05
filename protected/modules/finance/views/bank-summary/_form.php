<?php
   use yii\helpers\Html;
   use app\components\TActiveForm;
   use app\models\User;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\BankSummary */
   /* @var $form yii\widgets\ActiveForm */
   ?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
      $form = TActiveForm::begin([
         // 'layout' => 'horizontal',
          'id' => 'bank-summary-form',
          'options'=>[
           'class'=>'row'
           ]
      ]);
     ?>
     <div class="col-md-12">
         <?php 
      echo $form->errorSummary($model);
      ?>
     </div>
      <div class="col-md-6">
        <?php echo $form->field($model, 'bank_account_id')->dropDownList($model->getBankAccountOptions())  ?>
   <?php //echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
   <div class="row">
     <div class="col-md-6">
        <?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
     </div>
     <div class="col-md-6">
       <?php echo $form->field($model, 'amount')->textInput() ?>
     </div>
   </div>
  
   
      </div>
       <div class="col-md-6">
          <?php
      echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class, [
          // 'dateFormat' => 'php:Y-m-d',
          'options' => [
              'class' => 'form-control'
          ],
          'clientOptions' => [
              'minDate' => date('Y-m-d', strtotime('-7 days')),
              'maxDate' => date('Y-m-d'),
              'changeMonth' => true,
              'changeYear' => true
          ]
      ])?>
   <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
   <?php if(User::isAdmin()){?>  <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
   <?php }?>  
       </div>
<div class="form-group text-right col-md-12">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'bank-summary-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
      </div>
    
    
     <?php TActiveForm::end(); ?>
</div>