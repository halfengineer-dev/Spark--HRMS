<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Benefit */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
         <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
 		'id' => 'benefit-form',
 		'options'=>[
 			'class'=>'row'
 		]
    ]);
    ?>
    <div class="col-md-12">
    <?php

    echo $form->errorSummary($model);
    ?></div>


<div class="col-md-9">


		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	 		


		 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
		 
         <?php echo $form->field($model, 'terms_and_conditions')->textInput(['maxlength' => 256]) ?>
         
</div>

	<div class="col-md-3">

		 <?php echo $form->field($model, 'validity')->textInput() ?>


		 <?php echo $form->field($model, 'amount')->textInput()  ?>
	 		


	<?php //if(User::isAdmin()){?>	
	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php //}?>		

</div>

	<div class="form-group col-md-12 text-end">
		 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'benefit-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>


    <?php TActiveForm::end(); ?>

</div>
