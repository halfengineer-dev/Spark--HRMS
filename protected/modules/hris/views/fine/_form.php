<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\Fine */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
      <?php echo strtoupper(Yii::$app->controller->action->id); ?>
  </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'fine-form',
        'options' => [
            'class' => 'row'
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
</div>
	<div class="col-md-3">
	 <?php

echo $form->field($model, 'end_time')->widget(yii\jui\DatePicker::class, [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d', strtotime('-31 days')),
        'maxDate' => date('Y-m-d', strtotime('+31 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>

		 <?php echo $form->field($model, 'amount')->textInput()  ?>
		 	 <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(),['prompt' => ''/*, 'disabled' => true]*/])  ?>
	 		


	<?php if(User::isAdmin()){?>	 
	<?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		
</div>

	<div class="form-group col-md-12 text-end">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'fine-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
