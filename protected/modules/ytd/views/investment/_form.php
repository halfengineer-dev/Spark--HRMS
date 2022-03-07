<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\ytd\models\Investment */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'layout'=> TActiveForm::LAYOUT_HORIZONTAL,
    'id' => 'investment-form',
    'options' => [
        'class' => 'row'
    ]
]);
// echo $form->errorSummary($model);
?>
         <div class="col-md-6">
         <p style="color:red;">**Kindly fill the yearly data</p>
         <?php

        if (isset(Yii::$app->request->queryParams['id'])) {
            echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), [
                'prompt' => '',
                'disabled' => true
            ]);
        } else {
            echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), [
                'prompt' => ''
            ]);
        }
        ?>
        <?php echo $form->field($model, 'year')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'scheme_type_id')->inline()->radioList($model->getSchemeTypeOptions());?>
  
      						  
      						    <h5 class="text-center">Deduction u/s 24</h5>
                              <?php echo $form->field($model, 'housing_loan_interest')->textInput()->label('Interest on Housing Loan (Max: 200000/-)')  ?>
                              <h5 class="text-center">Deduction u/s
			80CCC</h5>
                              <?php echo $form->field($model, 'pension_funds')->textInput()  ?>
                               <h5 class="text-center">Deduction u/s
			80CCD(1)</h5>
                              <?php echo $form->field($model, 'central_gov_pension_scheme')->textInput()  ?>
                               <h5 class="text-center">Deduction u/s
			80CCD(1B)</h5>
                              <?php echo $form->field($model, 'national_pension_scheme')->textInput()  ?>
                               <h5 class="text-center">Deduction u/s 80</h5>
                              <?php echo $form->field($model, 'medical_individual')->textInput()->label('Medical Insurance Premium(Individual,Spouse & Children) (Max: 25000/-)')  ?>
                              <?php echo $form->field($model, 'medical_parents')->textInput()->label('Medical Insurance Premium(Parents) (Max: 25000/-)')  ?>
                              <?php echo $form->field($model, 'health_check_up')->textInput()->label('Preventive Health Check Up (Max: 5000/-)')  ?>
                              <?php echo $form->field($model, 'interest_on_loan')->textInput()  ?>
                              <?php echo $form->field($model, 'deduction_on_deposits')->textInput()->label('Deduction On Deposits in savings account (Max: 10000/-)')  ?>
                              <?php echo $form->field($model, 'other_deductions')->textInput()  ?>
                              <?php echo $form->field($model, 'previous_income')->textInput()  ?>
                              <?php echo $form->field($model, 'previous_pf')->textInput()  ?>
                              <?php echo $form->field($model, 'previous_pt')->textInput()  ?>
                              <?php echo $form->field($model, 'previous_tds')->textInput()  ?>
                              <?php echo $form->field($model, 'income_from_other_source')->textInput()  ?>
                             
                     </div>
	<div class="col-md-6">
		<h5 class="text-center">Exemption u/s 10</h5>
                              <?php echo $form->field($model, 'total_house_rent')->textInput() ?>
                              <div id="landlord_info" class="d-none">
                              <?php echo $form->field($model, 'landlord_name')->textInput(); ?>
                              <?php echo $form->field($model, 'landlord_pan')->textInput() ?>
                              </div>
                              
                              <?php echo $form->field($model, 'lta_total')->textInput()  ?>
		<h5 class="text-center">Deduction u/s 80C</h5>
                              <?php echo $form->field($model, 'lic')->textInput()  ?>
                              <?php echo $form->field($model, 'pf')->textInput()  ?>
                              <?php echo $form->field($model, 'ppf')->textInput()  ?>
                              <?php echo $form->field($model, 'vpf')->textInput()  ?>
                              <?php echo $form->field($model, 'nsc')->textInput()  ?>
                              <?php echo $form->field($model, 'ulip')->textInput()  ?>
                              <?php echo $form->field($model, 'elss')->textInput()  ?>
                              <?php echo $form->field($model, 'tution_fees')->textInput()  ?>
                              <?php echo $form->field($model, 'housing_loan_repayment')->textInput()  ?>
                              <?php echo $form->field($model, 'stamp_duty')->textInput()  ?>
                              <?php echo $form->field($model, 'infrastructure_bonds')->textInput()  ?>
                              <?php echo $form->field($model, 'bank_fixed_deposit')->textInput()  ?>
                              <?php echo $form->field($model, 'post_office_deposit')->textInput()  ?>
                              <?php echo $form->field($model, 'senior_citizen_savings')->textInput()  ?>
                              <?php echo $form->field($model, 'sukanya_scheme')->textInput()  ?>
                              <?php echo $form->field($model, 'others')->textInput()  ?>
		
                              <?php // echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>         </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'investment-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
<script>
var hra_paid = $("#investment-total_house_rent").val();
checkMaxLimit(hra_paid);
   $("#investment-total_house_rent").on("change", function() {
   	hra_paid = $(this).val();
   if( hra_paid != '' ){
   	checkMaxLimit(hra_paid);
   	 }
   });
   function checkMaxLimit(hra_paid){
   if(hra_paid > 100000){
  			 $("#landlord_info").removeClass("d-none");
   		}else{
   		     $("#landlord_info").addClass("d-none");
   		}
   }


</script>