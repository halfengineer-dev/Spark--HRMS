<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectRoom */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php

echo strtoupper(Yii::$app->controller->action->id);
?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_HORIZONTAL,
    'id' => 'project-room-form'
]);
echo $form->errorSummary($model);
?>
<div class="row content-center">
		<div class="col-md-6"> <?=$form->field($model, 'room_id')->textInput(['maxlength' => 128])?></div>
		<div class="col-md-6">    <?=$form->field($model, 'account')->textInput(['maxlength' => 64])?></div>
		<div class="col-md-6 d-none">  <?=$form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','disabled' => 'disabled'])->hiddenInput()->label(false)?></div>
		   <?php
    if (! User::isAdmin()) {
        ?>
    <div class="col-md-6">
              <?=$form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => ''])?>
              </div>
                    <?php
    }
    ?>
		<div class="col-md-6">
      
			<?=$form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => ''])?>

   </div>
		<div class="col-md-12 text-center">
         <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'project-room-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>

   </div>
	</div>
   <?php

TActiveForm::end();
?>
</div>