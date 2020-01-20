<?php
   use yii\helpers\Html;
   use app\components\TActiveForm;
   use app\models\User;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\poll\models\Post */
   /* @var $form yii\widgets\ActiveForm */
   ?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php 
      $form = TActiveForm::begin([
      		'id'	=> 'post-form',
      		'options'=>[
      			'class'=>'row'
      		]
      ]);
      ?>
   
   <div class="col-md-6">
   	<?php echo $form->field($model, 'question')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'option_1')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'option_2')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'option_3')->textInput(['maxlength' => 255])  ?>
      <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      <?php }?>		
   </div>
   <div class="col-md-6">
      <?php echo $form->field($model, 'option_4')->textInput(['maxlength' => 255])  ?>
      <?php echo $form->field($model, 'option_5')->textInput(['maxlength' => 255])  ?>
      <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
   </div>
   <div class="form-group col-md-12 text-right">
       <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'post-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
  </div>
   <?php TActiveForm::end(); ?>
</div>