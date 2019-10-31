<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ReleaseSheetItem */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'release-sheet-item-form'
    ]);

    echo $form->errorSummary($model);
    ?>

       <?php //echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','readonly' => 'readonly']) ?>
	 		


		 <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => ''])  ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '---SELECT----']) ?>
	 		


	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>


		 <?php echo  $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comment')->textarea(['rows' => 6]); */ ?>
	 		


	 	 <?php

    echo $form->field($model, 'release_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d'),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>	
         <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'release-sheet-item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
