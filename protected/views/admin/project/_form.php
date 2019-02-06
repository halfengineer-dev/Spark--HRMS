<?php
use app\components\TActiveForm;
use dosamigos\datepicker\DatePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Project */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'project-form'
    
    ]);
    ?>

<div class="col-md-9">
		<div class="row">

			<div class="col-md-12"><?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]); ?> </div>
			<div class="col-md-4"></div>

			<div class="col-md-4"></div>
		</div>
	 	 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
	 	
	 	 <?= (Yii::$app->controller->action->id=='update')? $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ):''; //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
	 	
		

	</div>
	<div class="col-md-3">

		<div class="row">
		
		<?php

echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::className(), [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'value' => 'Y-m-d',
        'changeMonth' => true,
        'changeYear' => true,
        'startDate' => date('Y-m-d H:i:s'),
        'todayBtn' => true,
        'autoclose' => true,
    ]
])?>

<?php

echo $form->field($model, 'planned_end_date')->widget(yii\jui\DatePicker::className(), [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'value' => 'Y-m-d',
        'changeMonth' => true,
        'changeYear' => true,
        'startDate' => date('Y-m-d H:i:s'),
        'todayBtn' => true,
        'autoclose' => true,
    ]
])?>
	<?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?> 
		 
	 	<?php echo $form->field($model, 'files[]')->fileInput(['multiple' => 'multiple']); ?>

	 	</div>
	</div>

	<div class="form-group">
		<div
			class="col-md-11 col-md-offset-1 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
