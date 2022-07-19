<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Branch */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
	<?=strtoupper(Yii::$app->controller->action->id);?>
</header>
<div class="card-body">
    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'branch-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
<div class="col-md-6">
	<?=$form->field($model, 'title')->textInput(['maxlength' => 255])?>
    <?php
    echo $form->field($model, 'open_date')->widget(yii\jui\DatePicker::class, [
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
    <?=$form->field($model, 'address')->textInput(['maxlength' => 255])?>
</div>
	<div class="col-md-6">
		<?=$form->field($model, 'country')->textInput(['maxlength' => 255])?>
        <?php
        if (User::isAdmin()) {
            echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions())?>
        	 <?php
        }
        ?>
        <?=$form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => ''])?>

</div>
    <div class="form-group col-md-12  text-right">
		<?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'branch-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
    </div>

    <?php
    TActiveForm::end();
    ?>
</div>
