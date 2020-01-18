<?php
   use yii\helpers\Html;
   use app\components\TActiveForm;
   use app\models\User;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\Currency */
   /* @var $form yii\widgets\ActiveForm */
   ?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php 
      $form = TActiveForm::begin([
      			'id'	=> 'currency-form',
                         'options'=>[
                        'class'=>'row'
                      ]
      
      						]);?>
    <div class="col-md-12">
       <?php                
      echo $form->errorSummary($model);   
      ?>
    </div>
    <div class="col-md-6">
        <?php echo $form->field($model, 'name')->textInput(['maxlength' => 512]) ?>
   <?php echo $form->field($model, 'symbol')->textInput(['maxlength' => 512]) ?>
   <?php echo $form->field($model, 'ex_rate')->textInput() ?>
    </div>
     <div class="col-md-6">
       
   <?php if(User::isAdmin()){?>   <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
   <?php }?>      
   <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
   
     </div>
 
   <div class="form-group text-right col-md-12">
   <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'currency-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
      </div>

   <?php TActiveForm::end(); ?>
</div>