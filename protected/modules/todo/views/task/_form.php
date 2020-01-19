<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Task */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="card">
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
      'id' => 'task-form',
      'options'=>[
        'class'=>'row'
      ]
    ]);
    ?>
    <div class="col-md-12">
    <?php

    echo $form->errorSummary($model);
    ?></div>
    <div class="col-md-6 offset-md-3">

		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		
		 <?php echo $form->field($model, 'category_id')->dropDownList($model->getCategoryOptions(), ['prompt' => '']) ?>

		 <?php

echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('d-m-Y'),
        'maxDate' => date('d-m-Y', strtotime('+30 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>

	   <div class="form-group text-center">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'task-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
</div>