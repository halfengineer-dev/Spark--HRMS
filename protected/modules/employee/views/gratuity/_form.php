<?php
use app\components\TActiveForm;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gratuity */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?=strtoupper(Yii::$app->controller->action->id);?>
   <?="Gratuity For " . $model->employee;?>
</header>
<div class="card-body">
    <?php
    $form = TActiveForm::begin([
        'id' => 'gratuity-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    echo $form->errorSummary($model);
    ?>
      <div class="col-md-4">
              <?php
            echo $form->field($model, 'amount')->textInput()?>
            </div>
	<div class="col-md-4">
             <?php
            $from_date = strtotime($model->from_date);

            echo $form->field($model, 'from_date')->widget(yii\jui\DatePicker::class, [
                // 'dateFormat' => 'php:Y-m-d',
                'options' => [
                    'class' => 'form-control'
                ],
                'clientOptions' => [
                    'minDate' => \date('Y-m-d', strtotime('-1 year', $from_date)),
                    'maxDate' => \date('Y-m-d', strtotime('+ 1 year', $from_date)),
                    'changeMonth' => true,
                    'changeYear' => true
                ]
            ])?>
            </div>
	<div class="col-md-4">
            <?php
            $to_date = strtotime($model->to_date);
            echo $form->field($model, 'to_date')->widget(yii\jui\DatePicker::class, [
                'options' => [
                    'class' => 'form-control'
                ],
                'clientOptions' => [
                    'minDate' => \date('Y-m-d', strtotime('-1 year', $to_date)),
                    'maxDate' => \date('Y-m-d', strtotime('+1 year', $to_date)),
                    'changeMonth' => true,
                    'changeYear' => true
                ]
            ])?>
	</div>
	<div class="col-md-4 ">
		<p>
			<strong>Basic Pay : </strong><?=$model->basic?></p>
		<p>
			<strong>Job Tenure : </strong> <?="$model->duration Year"?></p>
		<p>
			<strong>Calculation : </strong> <?="($model->basic * $model->duration * 15) / 26"?></p>
	</div>
	<div class="col-md-12 text-center">
 	 <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'gratuity-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
</div>
<?php
TActiveForm::end();
?>
</div>