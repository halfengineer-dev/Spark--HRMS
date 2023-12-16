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
?>
<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 custom-control custom-switch mb-2">
<?php
echo $form->field($model, 'enable')
    ->checkbox([
    'id' => $model->getFormAttributeId('enable'),
    'class' => 'custom-control-input',
    'onchange' => 'this.form.submit()'
])
    ->label(true, [
    'class' => 'custom-control-label'
]);
?>
</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 custom-control custom-switch mb-2">
                    <?php
                    echo $form->field($model, 'useUserStatustimeForAttendace')
                        ->checkbox([
                        'id' => $model->getFormAttributeId('useUserStatustimeForAttendace'),
                        'class' => 'custom-control-input',
                        'onchange' => 'this.form.submit()'
                    ])
                        ->label(true, [
                        'class' => 'custom-control-label'
                    ]);
                    ?>
                    </div>

			</div>

			<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 custom-control custom-switch mb-2">
<?php
echo $form->field($model, 'markAbsentifProjectStatusRejected')
    ->checkbox([
    'id' => $model->getFormAttributeId('markAbsentifProjectStatusRejected'),
    'class' => 'custom-control-input',
    'onchange' => 'this.form.submit()'
])
    ->label(true, [
    'class' => 'custom-control-label'
]);
?>
</div>

			</div>
			<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 custom-control custom-switch mb-2">
<?php
echo $form->field($model, 'markPresentFromFeeds')
    ->checkbox([
    'id' => $model->getFormAttributeId('markPresentFromFeeds'),
    'class' => 'custom-control-input',
    'onchange' => 'this.form.submit()'
])
    ->label(true, [
    'class' => 'custom-control-label'
]);
?>
</div>

			</div>
 <?php TActiveForm::end(); ?>
		
		<!-- settings -->

		</div>
	</div>
</div>