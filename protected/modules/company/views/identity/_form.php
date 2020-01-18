<?php
   use yii\helpers\Html;
   use app\components\TActiveForm;
   use app\models\User;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\company\models\Identity */
   /* @var $form yii\widgets\ActiveForm */
   ?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
      $form = TActiveForm::begin([
          // 'layout' => 'horizontal',
          'id' => 'identity-form',
          'options'=>[
          	'class'=>'row'
          ]
      ]);
      
      ?>
   <div class="col-md-9">
      <?php echo $form->field($model, 'registration_no')->textInput(['maxlength' => 255]) ?>
      <?php
         echo $form->field($model, 'registration_date')->widget(yii\jui\DatePicker::class, [
             // 'dateFormat' => 'php:Y-m-d',
             'options' => [
                 'class' => 'form-control'
             ],
             'clientOptions' => [
                 'minDate' => '2000-01-01',
                 'maxDate' => date('Y-m-d'),
                 'changeMonth' => true,
                 'changeYear' => true
             ]
         ])?>
      <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ] ] ); //->textarea(['rows' => 6]); ?>
   </div>
   <div class="col-md-3">
      <?php echo $form->field($model, 'pan')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'gst')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'pf_no')->textInput(['maxlength' => 255])  ?>
      <?php echo $form->field($model, 'esi')->textInput(['maxlength' => 255])  ?>
      <?php echo $form->field($model, 'domain')->textInput(['maxlength' => 255])  ?>
      <?php echo $form->field($model, 'website')->textInput(['maxlength' => 255])  ?>
      <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
      <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      <?php }?>		
      <?php //echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
   </div>
   <div class="form-group col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'identity-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>