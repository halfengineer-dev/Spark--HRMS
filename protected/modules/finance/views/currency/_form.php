<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Currency */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?=strtoupper(Yii::$app->controller->action->id);?>
</header>
<div class="card-body">
   <?php
$form = TActiveForm::begin([
    'id' => 'currency-form',
    'options' => [
        'class' => 'row'
    ]
]);
?>
    <div class="col-md-12">
       <?=$form->errorSummary($model);?>
    </div>
<div class="col-md-6">
	<?=$form->field($model, 'name')->textInput(['maxlength' => 512])?>
	<?=$form->field($model, 'symbol')->textInput(['maxlength' => 512])?>
</div>
 <div class="col-md-6">
	<?=$form->field($model, 'ex_rate')->textInput()?>
    <?php
    if (User::isAdmin()) {
        ?>   <?=$form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => ''])?>
       <?php
    }
    ?>
 </div>
   <div class="form-group text-right col-md-12">
   <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'currency-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
      </div>

   <?php

TActiveForm::end();
?>
</div>