<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\Profile;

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
						'id'	=> 'item-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'month')->widget(yii\jui\DatePicker::class,
			[
					//'dateFormat' => 'php:Y-m-d',
	 				'options' => [ 'class' => 'form-control' ],
	 				'clientOptions' =>
	 				[
			'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d',strtotime('+30 days')),
			'changeMonth' => true,'changeYear' => true ] ]) ?>
	 		


		 <?php echo $form->field($model, 'amount')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'head_id')->dropDownList($model->getHeadOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		

			
			
			
			<div class="col-md-2">
<?php  echo "<b>Select User</b>";?>

<div class="slctall">
				<input type="checkbox" id="selectall" /> <span>Select All</span>
			</div>
</div>
<div class="col-md-10">
<?php echo $form->field($model, 'employee_id')->checkboxList($model->getEmp(),['options' => 'checkbox1']); 
?>

</div>  
			
			
			
			
			
			
		 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
	 		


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
            $('.checkbox1').each(function() { //loop through each checkbox
                this.checked = true;  //select all checkboxes with class "checkbox1"              
            });
        }else{
            $('.checkbox1').each(function() { //loop through each checkbox
                this.checked = false; //deselect all checkboxes with class "checkbox1"                      
            });        
        } 
    });
   
});
</script>