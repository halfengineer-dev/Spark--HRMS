<?php
   use app\components\TActiveForm;
   use app\models\User;
   use yii\helpers\Html;
   use app\modules\finance\models\ChequeTemplate;
   use app\modules\finance\models\Cheque;
   
   /* @var $this yii\web\View */
   /* @var $model app\modules\finance\models\ChequeTemplate */
   /* @var $form yii\widgets\ActiveForm */
   ?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
      $form = TActiveForm::begin([
      'id' => 'cheque-template-form',
      'options'=>[
        'class'=>'row'
      ]
      ]);
      ?>
      <div class="col-md-12">
      <?php
      echo $form->errorSummary($model);
      ?></div>
   <div class="col-md-12">
      <div class="row">
         <div class="col-md-9">
            <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
            <?php //echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); */ ?>
         </div>
         <div class="col-md-3">
            <?php echo $form->field($model, 'content_file')->fileInput()  ?>
            <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
         </div>
         <div class="col-md-4">
            <p class="help-block" align="left">Allowed templete keys are:</p>
            <ul>
               <?php
                  foreach (Cheque::getKeys() as $key => $value) {
                      echo "<li> {{$key}} => $value ";
                  }
                  ?>
            </ul>
         </div>
         <div class="form-group col-md-12 text-right">
           <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'cheque-template-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
         
         <?php TActiveForm::end(); ?>
      </div>
   </div>
</div>