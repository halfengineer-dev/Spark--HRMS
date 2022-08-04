<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Address */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'address-form',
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
	<div class="col-md-6">
		 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
		 <?php echo $form->field($model, 'address1')->textInput(['maxlength' => 255]) ?>
	 		
		<?php echo $form->field($model, 'address2')->textInput(['maxlength' => 255])  ?>
	 	<?php echo $form->field($model, 'address3')->textInput(['maxlength' => 255])  ?>
	 	 <?php echo $form->field($model, 'pin_code')->textInput() ?>
</div>
	<div class="col-md-6">
 <?php echo $form->field($model, 'city')->textInput(['maxlength' => 255]) ?>
 <?php echo $form->field($model, 'state')->textInput(['maxlength' => 255]) ?>
 <?php echo $form->field($model, 'country')->dropDownList($model->getCountryOptions(), ['value' => 'India']) ?>
 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>	
</div>
	<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'address-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

    <?php TActiveForm::end(); ?>
</div>