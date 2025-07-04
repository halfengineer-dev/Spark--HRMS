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
			  <?php echo ucfirst(Yii::$app->controller->module->id); ?> 
			</header>
		<div class="card-body">	
   <?php

$form = TActiveForm::begin([
    'id' => 'setting-form',
    'layout' => TActiveForm::LAYOUT_HORIZONTAL,
    'enableAjaxValidation' => false,
    'enableClientValidation' => false
]);

echo $model->getFormField($form, 'enable');
echo $model->getFormField($form, 'allowExtendTaskEndDate');
echo $model->getFormField($form, 'autoApproveStatusIfMerged');
echo $model->getFormField($form, 'autoDeleteUserInProject');
TActiveForm::end();
?>
		
		<!-- settings -->

		</div>
	</div>
</div>