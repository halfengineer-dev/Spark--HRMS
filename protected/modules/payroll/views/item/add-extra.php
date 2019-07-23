<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use app\modules\payroll\models\Item;

/* @var $this yii\web\View */
/* @var $model app\modules\payroll\models\Item */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'item-form'
    ]);

    // echo $form->errorSummary($model);
    ?>
		<?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
		
		 <?php

echo $form->field($model, 'month')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d', strtotime('+30 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 		

		
		 <?php echo $form->field($model, 'head_id')->dropDownList($model->getHeadOptions(), ['prompt' => '']) ?>
		 
	 	 <?php echo $form->field($model, 'amount')->textInput() ?>
	 		
		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()); ?>
	 		

	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
		


	<?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>

	<div class="col-md-2">
		<div class="slctall">
			<input type="checkbox" id="selectall" /> <span>Select All</span>
		</div>
	</div>

	<?= Html::activeCheckboxList($model, 'employee_id', $model->getEmployeeOptions(), ['itemOptions'=>['class' => 'test', 'templates' => 's']]);?>

	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>

<script type="text/javascript">
$(document).ready(function() {
    $('#selectall').click(function(event) {  //on click
        if(this.checked) { // check select status
            $('input[type="checkbox"]').each(function() { //loop through each checkbox
                this.checked = true;  //select all checkboxes with class "checkbox1"              
            });
        }else{
            $('input[type="checkbox"]').each(function() { //loop through each checkbox
                this.checked = false; //deselect all checkboxes with class "checkbox1"                      
            });        
        } 
    });
   
});
</script>