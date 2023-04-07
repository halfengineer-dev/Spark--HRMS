<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use kartik\select2\Select2;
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
?>
<div class="col-md-12">
<?php 
echo $form->errorSummary($model);
?>
</div>
	<div class="col-md-6">
        <?=$form->field($model, 'award_type_id')->dropDownList($model->getAwardTypeEventOptions(), ['prompt' => ''])?>
        <?php
        echo $form->field($model, 'employee_id')->widget(Select2::classname(), [
            'data' => $model->getEmployeesOptions(),
            'options' => [
                'placeholder' => '---SELECT---'
            ],
            'pluginOptions' => [
                'allowClear' => true
            ]
        ]);
        ?>
      	<?=$form->field($model, 'recommended_by_id')->dropDownList($model->getRecommendedByOptions())?>
      	<?php

    if (User::hasDepartment('HR') && Yii::$app->controller->action->id == 'update') {
        ?>
        <?=$form->field($model, 'attendance')->textInput()?>
        <?=$form->field($model, 'review_rating')->textInput()?>
        <?=$form->field($model, 'overall_rating')->textInput()?>
        <?php }?>
	</div>
	<div class="col-md-6">
        
        <?php
        echo $form->field($model, 'remark')->widget(app\components\TRichTextEditor::className(), [
            'options' => [
                'rows' => 6
            ],
            'preset' => 'basic'
        ]);
        ?>
        <?php
        if (User::isAdmin()) {
            ?>      <?=$form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => ''])?>
        <?php
        }
        ?>
	</div>
	<div class="col-md-12 text-right">
      <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'award-nominee-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
   </div>
   <?php

TActiveForm::end();
?>
</div>