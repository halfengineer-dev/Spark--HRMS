<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gratuity */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?=strtoupper(Yii::$app->controller->action->id);?>
</header>
<div class="card-body">
    <?php
    $form = TActiveForm::begin([
        'id' => 'gratuity-form'
    ]);
    echo $form->errorSummary($model);
    ?>
<div class="row">
	<div class="col-md-3"></div>
     <div class="col-md-6">
              <?php
            echo $form->field($model, 'amount')->textInput()?>
              <?php
            echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), [
                'prompt' => ''
            ])?>
             <?php
            echo $form->field($model, 'from_date')->widget(yii\jui\DatePicker::class, [
                // 'dateFormat' => 'php:Y-m-d',
                'options' => [
                    'class' => 'form-control'
                ],
                'clientOptions' => [
                    'minDate' => \date('Y-m-d'),
                    'maxDate' => \date('Y-m-d', strtotime('+30 days')),
                    'changeMonth' => true,
                    'changeYear' => true
                ]
            ])?>
            <?php
            echo $form->field($model, 'to_date')->widget(yii\jui\DatePicker::class, [
                'options' => [
                    'class' => 'form-control'
                ],
                'clientOptions' => [
                    'minDate' => \date('Y-m-d'),
                    'maxDate' => \date('Y-m-d', strtotime('+30 days')),
                    'changeMonth' => true,
                    'changeYear' => true
                ]
            ])?>
	</div>
</div>
<div class="col-md-12 text-center">
 	 <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'gratuity-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
</div>
<?php
TActiveForm::end();
?>
</div>