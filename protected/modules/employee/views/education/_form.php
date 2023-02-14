<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Education */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'education-form',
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

         <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true])?>
         
          <?php echo  $form->field($model, 'remark')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
        <?php /*echo  $form->field($model, 'remark')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'remark')->textarea(['rows' => 6]); */ ?>
</div>
	<div class="col-md-3">
	 <?php echo $form->field($model, 'course')->dropDownList($model->getCourseOptions())  ?>
	  <?php echo $form->field($model, 'institute')->textInput(['maxlength' => 255]) ?>
	 <?php echo $form->field($model, 'university')->textInput(['maxlength' => 255]) ?>
	 <?php echo $form->field($model, 'marks')->textInput(['maxlength' => 128])  ?>
	<?php echo $form->field($model, 'stream')->dropDownList($model->getStreamOptions())  ?>
	  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
    <?php
    echo $form->field($model, 'start_date')->widget(DatePicker::class, [
        'options' => [
            'class' => 'form-control',
            'autocomplete' => 'off'
        ],
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd',
            'autoclose' => true,
            'todayHighlight' => true,
            'startDate' => date('Y-m-d', strtotime('-30 years')),
            'endDate' => date('Y-m-d')
        ]
    ])?>
	 
	   <?php
    echo $form->field($model, 'end_date')->widget(DatePicker::class, [
        'options' => [
            'class' => 'form-control',
            'autocomplete' => 'off'
        ],
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'startDate' => date('Y-m-d', strtotime('-30 years')),
            'endDate' => date('Y-m-d', strtotime('+1 year'))
        ]
    ])?>
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
</div>
	<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'education-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>
<?php TActiveForm::end(); ?>

</div>
