<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\WorkHistory */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'work-history-form',
         'options'=>[
             'class'=>'row'
          ]
    ]);
?>
<div class="col-md-12">
    <?php
    echo $form->errorSummary($model);
    ?>
</div>

<div class="col-md-9">
         <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
		
        <?php echo  $form->field($model, 'work_description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_description')->textarea(['rows' => 6]); */ ?>
<?php echo  $form->field($model, 'projects_done')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'projects_done')->textarea(['rows' => 6]); */ ?>
		
</div>

<div class="col-md-3">
<?php echo $form->field($model, 'company_name')->textInput(['maxlength' => 255]) ?>
<?php echo $form->field($model, 'is_current_job')->checkbox()//$form->field($model, 'is_current_job')->widget(kartik\widgets\SwitchInput::class,[]) ?>
<?php echo $form->field($model, 'designation')->textInput(['maxlength' => 255])  ?>
	 		
 <?php echo $form->field($model, 'relieving_type_id')->dropDownList($model->getRelievingTypeOptions(), ['prompt' => '']) ?>
 <?php echo $form->field($model, 'salary')->textInput(['maxlength' => 255])  ?>
	 		
 <?php echo $form->field($model, 'leaving_reason')->textInput(['maxlength' => 255])  ?>
 <?php

echo $form->field($model, 'start_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		
 <?php

echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
		 
</div>
<div class="form-group col-md-12 text-center">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'work-history-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

<?php TActiveForm::end(); ?>

</div>
