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
				<div class="col-xl-4 col-lg-6 col-md-6 mb-2">
                <div class="form-check form-switch">
                <?php
echo $form->field($model, 'enable')
    ->checkbox([
    'id' => $model->getFormAttributeId('enable'),
    'class' => 'form-check-input',
    'role' => 'switch',
    'onchange' => 'this.form.submit()'
])
    ->label(true, [
    'class' => 'form-check-label'
]);
?>
  
</div>

</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 mb-2">
                <div class="form-check form-switch">
                    <?php
                    echo $form->field($model, 'useUserStatustimeForAttendace')
                        ->checkbox([
                        'id' => $model->getFormAttributeId('useUserStatustimeForAttendace'),
                        'class' => 'form-check-input',
                        'role' => 'switch',
                        'onchange' => 'this.form.submit()'
                    ])
                        ->label(true, [
                        'class' => 'form-check-label'
                    ]);
                    ?>
                </div>
                    </div>

			</div>

			<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 mb-2">
                <div class="form-check form-switch">
<?php
echo $form->field($model, 'markAbsentifProjectStatusRejected')
    ->checkbox([
    'id' => $model->getFormAttributeId('markAbsentifProjectStatusRejected'),
    'class' => 'form-check-input',
    'role' => 'switch',
    'onchange' => 'this.form.submit()'
])
    ->label(true, [
    'class' => 'form-check-label'
]);
?>
                </div>
</div>

			</div>
			<div class="row justify-content-center">
				<div class="col-xl-4 col-lg-6 col-md-6 mb-2">
                <div class="form-check form-switch">
<?php
echo $form->field($model, 'markPresentFromFeeds')
    ->checkbox([
    'id' => $model->getFormAttributeId('markPresentFromFeeds'),
    'class' => 'form-check-input',
    'role' => 'switch',
    'onchange' => 'this.form.submit()'
])
    ->label(true, [
    'class' => 'form-check-label'
]);
?>
</div>
                </div>

			</div>
 <?php TActiveForm::end(); ?>
		
		<!-- settings -->

		</div>
	</div>
</div>