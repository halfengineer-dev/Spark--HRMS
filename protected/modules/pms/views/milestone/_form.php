<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Milestone */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
       <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'milestone-form',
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

	     <?php echo $form->field($model, 'code')->textInput() ?>
	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 128]) ?>
	 	
		 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );?>
		 

</div>
	<div class="col-md-3">
	
 <?php // $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','disabled'=>'disabled']) ?>
 
  <?php
echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	<?php

echo $form->field($model, 'planned_end_date')->widget(yii\jui\DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>

 <?php
echo $form->field($model, 'estimated_time')
    ->textInput([])
    ->label('Estimated Time In Hours');
// echo $form->field($model, 'estimated_time')->widget(TimePicker::classname(), [
// 'options' => [
// 'placeholder' => 'Enter estimated time...'
// ],
// 'pluginOptions' => [
// 'format' => 'HH:ii',
// 'autoclose' => true,
// 'showMeridian' => false,
// 'defaultTime' => '10:00'
// ]
// ]);
?> 
    <?php echo $form->field($model, 'amount')->textInput() ?>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		
	 
	 		<?php echo $form->field($model, 'currency_type_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
			
	 	   <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '---SELECT---'])  ?>
	 		 
	 		<?php echo $form->field($model, 'is_extended')->checkbox()  ?>
	 		
	 			</div>

	<div class="form-group col-md-12 text-right">
		        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'milestone-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
	</div>

    <?php TActiveForm::end(); ?>

</div>
