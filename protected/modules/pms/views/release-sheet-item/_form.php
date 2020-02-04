<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ReleaseSheetItem */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'release-sheet-item-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">
        <?php
        echo $form->errorSummary($model);
        ?>
    </div>

	<div class="col-md-9">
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
	 		
 <?php echo  $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comment')->textarea(['rows' => 6]); */ ?>
	 		
</div>
	<div class="col-md-3">
		
		 <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => ''])  ?>
		 
		  <?php echo $form->field($model, 'milestone_id')->dropDownList($model->getMilestoneOptions()) ?>
	 		
        <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '---SELECT----']) ?>
	 		
     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
		
		</div>

	<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'release-sheet-item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
  	</div>

    <?php TActiveForm::end(); ?>

</div>
