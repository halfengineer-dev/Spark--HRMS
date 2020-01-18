<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Cheque */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
     'id' => 'cheque-form',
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
<div class="col-md-6">

	 <?php echo $form->field($model, 'issued_to')->textInput(['maxlength' => 255]) ?>
	 		
	 <?php echo $form->field($model, 'amount')->textInput() ?>
	 		
	 		

<?php

echo $form->field($model, 'image_file', [
    'enableAjaxValidation' => false,
    'enableClientValidation' => true
])->fileInput();
?>
 <?php echo $form->field($model, 'expense_id')->dropDownList($model->getExpenseOptions())  ?>
	 		
 <?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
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
	 		

	</div>
	<div class="col-md-6">
		 <?php echo $form->field($model, 'check_no')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions()) ?>
		 
		 
		 <?php echo $form->field($model, 'is_payee')->checkbox() ?>
	 			</div>




	<div class="form-group col-md-12 text-right">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'cheque-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	

    <?php TActiveForm::end(); ?>

</div>
