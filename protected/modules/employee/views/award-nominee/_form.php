<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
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
    //
    'id' => 'award-nominee-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
echo $form->errorSummary($model);
?>
	<div class="col-md-6">
        <?=$form->field($model, 'award_type_id')->dropDownList($model->getAwardTypeOptions(), ['prompt' => ''])?>
        <?=$form->field($model, 'employee_id')->dropDownList($model->getEmployeesOptions(), ['prompt' => ''])?>
      	<?=$form->field($model, 'recommended_by_id')->dropDownList($model->getRecommendedByOptions())?>
	</div>
	<div class="col-md-6">
        <?php

        if (User::hasDepartment('HR')) {
            ?>
        <?=$form->field($model, 'attendance')->textInput()?>
        <?=$form->field($model, 'review_rating')->textInput()?>
        <?=$form->field($model, 'overall_rating')->textInput();}?>
        <?php
        if (User::isAdmin()) {
            ?>      <?=$form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => ''])?>
        <?php
        }
        ?>
        <?php
        echo $form->field($model, 'remark')->widget(app\components\TRichTextEditor::className(), [
            'options' => [
                'rows' => 6
            ],
            'preset' => 'basic'
        ]);
        ?>
	</div>
	<div class="col-md-12 text-right">
      <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'award-nominee-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
   </div>
   <?php

TActiveForm::end();
?>
</div>