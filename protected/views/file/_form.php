<?php
use yii\helpers\Html;
use app\components\TActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\File */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'file-form'
    ]);
    ?>





		 <?php echo $form->field($model, 'name')->textInput(['maxlength' => 1024]) ?>
	 		


		 <?php echo $form->field($model, 'size')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'key')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php echo $form->field($model, 'model_type')->textInput(['maxlength' => 128]) ?>
	 		


		 <?php echo $form->field($model, 'model_id')->textInput() ?>
	 		


		 <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '']) ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'file-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
