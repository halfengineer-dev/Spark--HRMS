<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Consumer */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'consumer-form'
]);
echo $form->errorSummary($model);
?>
<div class="col-md-12">
		<div class="row">
			<div class="col-md-6">
                  <?php /*echo $form->field($model, 'record_id')->dropDownList($model->getRecordOptions(), ['prompt' => '']) */ ?>
                              <?php echo $form->field($model, 'user_id')->dropDownList(User::getActiveUsers(), ['prompt' => ''])  ?>
                              <?php /*echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => ''])*/ ?>
                        
      </div>
      
			<div class="col-md-6">
                        <?php
    /*
     * echo $form->field($model, 'in_time')->widget(yii\jui\DatePicker::class,
     * [
     * //'dateFormat' => 'php:Y-m-d',
     * 'options' => [ 'class' => 'form-control' ],
     * 'clientOptions' =>
     * [
     * 'minDate' => date('Y-m-d'),
     * 'maxDate' => date('Y-m-d',strtotime('+30 days')),
     * 'changeMonth' => true,'changeYear' => true ] ])
     */
    ?>
                              <?php
                            /*
                             * echo $form->field($model, 'out_time')->widget(yii\jui\DatePicker::class,
                             * [
                             * //'dateFormat' => 'php:Y-m-d',
                             * 'options' => [ 'class' => 'form-control' ],
                             * 'clientOptions' =>
                             * [
                             * 'minDate' => date('Y-m-d'),
                             * 'maxDate' => date('Y-m-d',strtotime('+30 days')),
                             * 'changeMonth' => true,'changeYear' => true ] ])
                             */
                            ?>
                            <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>      
                              <?php echo $form->field($model, 'is_verified')->checkbox() ?>
                              </div>
                  <div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'consumer-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
</div>