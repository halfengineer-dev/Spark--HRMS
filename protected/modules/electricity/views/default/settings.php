<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\scheduler\models\SettingsForm $model */
/** @var TActiveForm $form */
?>
<div class="wrapper">
	<div class="card">
		<header class="card-header">
			  <?php

    echo ucfirst(Yii::$app->controller->module->id);
    ?>
			</header>
		<div class="card-body">
<?php
$form = TActiveForm::begin([
    'id' => 'setting-form',
    'layout' => TActiveForm::LAYOUT_HORIZONTAL,
    'enableAjaxValidation' => false,
    'enableClientValidation' => false
]);

echo $form->field($model, 'daily_limit')->textInput([
    'type' => 'number',
    'maxlength' => true,
    'onchange' => 'this.form.submit()'
]);
// echo $model->getFormField($form, 'allowExtendTaskEndDate');
// echo $model->getFormField($form, 'autoApproveStatusIfMerged');
TActiveForm::end();
?>

		<!-- settings -->

		</div>
	</div>
</div>