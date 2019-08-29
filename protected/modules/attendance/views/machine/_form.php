<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Machine */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'machine-form'
    ]);

 //   echo $form->errorSummary($model);
    ?>





		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'gate_no')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'ip_address')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'message')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'unique_id')->textInput(['maxlength' => 255]); ?>
	 		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'machine-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
