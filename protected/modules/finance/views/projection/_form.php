<?php
   use yii\helpers\Html;
   use app\components\TActiveForm;
   use app\models\User;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\Projection */
   /* @var $form yii\widgets\ActiveForm */
   ?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php 
      $form = TActiveForm::begin([
      					 'layout' => 'horizontal',
      						'id'	=> 'projection-form',
                         'options'=>[
                        'class'=>'row'
                      ]
      						]);
      						
      						
    //  echo $form->errorSummary($model);	
      ?>
      <div class="col-md-6">
           <?php echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class,
      [
            //'dateFormat' => 'php:Y-m-d',
               'options' => [ 'class' => 'form-control' ],
               'clientOptions' =>
               [
      //'minDate' => 0,
      'changeMonth' => true,'changeYear' => true ] ]) ?>
   <?php echo $form->field($model, 'income')->textInput() ?>
   <?php echo $form->field($model, 'expense')->textInput() ?>
      <?php echo $form->field($model, 'new_orders')->textInput() ?>
      </div>
      <div class="col-md-6">
          <?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
   <?php if(User::isAdmin()){?>   <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
   <?php }?>      
   <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions())  ?>
   
      </div>
 
  <div class="form-group col-md-12 text-right">
       <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'projection-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 </div>
  
   <?php TActiveForm::end(); ?>
</div>