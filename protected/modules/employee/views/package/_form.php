<?php
use app\components\TActiveForm;
use app\models\User;
use app\modules\payroll\models\SettingsForm;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Package */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
    <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'package-form',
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
        <h4 class="text-center mb-20">Earnings</h4>
        <?php echo $form->field($model, 'gross')->textInput() ?>
        <?php echo $form->field($model, 'basic')->textInput() ?>
        <?php echo $form->field($model, 'hra')->textInput() ?>
        <?php echo $form->field($model, 'others')->textInput() ?>
        <?php echo $form->field($model, 'conveyance_allowance')->textInput() ?>
        <?php echo $form->field($model, 'medical')->textInput() ?>
        <?php echo $form->field($model, 'gratuity')->textInput() ?>
        <?php echo $form->field($model, 'employer_pf')->textInput() ?>
        <?php echo $form->field($model, 'employer_esi')->textInput() ?>
        <?php echo $form->field($model, 'ctc')->textInput() ?>
        <?php echo $form->field($model, 'in_hand')->textInput() ?>
        <?php echo $form->field($model, 'stipend')->checkbox() ?>
    </div>

    <div class="col-md-6">

        <h4 class="text-center mb-20">Deductions</h4>
        <?php echo $form->field($model, 'pf')->textInput() ?>

        <?php echo $form->field($model, 'esi')->textInput() ?>

        <?php echo $form->field($model, 'pt')->textInput() ?>

        <?php echo $form->field($model, 'tds')->textInput() ?>

        <?php echo $form->field($model, 'loyalty_bonus')->textInput() ?>

        <?php $payrollSettings = new SettingsForm(); ?>
        <?php if ($payrollSettings->enable_meal) { ?>
            <?php echo $form->field($model, 'meal_benefits')->textInput() ?>
        <?php } ?>

        <?php echo $form->field($model, 'insurance')->textInput() ?>

        <?php echo $form->field($model, 'total')->textInput(['readonly' => true])->label("Total Deductions") ?>

        <?php echo $form->field($model, 'designation_id')->dropDownList($model->getDesignationOptions()) ?>
        <?php

        echo $form->field($model, 'effective_from_date')->widget(yii\jui\DatePicker::class, [
            // 'dateFormat' => 'php:Y-m-d',
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'changeMonth' => true,
                'changeYear' => true
            ]
        ]) ?>
        <?php

        echo $form->field($model, 'lock_date')->widget(yii\jui\DatePicker::class, [
            // 'dateFormat' => 'php:Y-m-d',
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'changeMonth' => true,
                'changeYear' => true
            ]
        ]) ?>
        <?php

        echo $form->field($model, 'next_review_date')->widget(yii\jui\DatePicker::class, [
            // 'dateFormat' => 'php:Y-m-d',
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'changeMonth' => true,
                'changeYear' => true
            ]
        ]) ?>

        <?php if (User::isAdmin()) { ?>
            <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
        <?php } ?>
        <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>


    </div>

    <div class="form-group col-md-12 text-end">
        <?php if (!$model->isNewRecord) { ?>
            <button class="btn btn-info mb-10" name="update" type="submit" href=<?= Url::toRoute(['add', 'id' => $model->employee_id]) ?>>Update</button>
        <?php } else { ?>
            <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'package-form-submit', 'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php } ?>


    <?php TActiveForm::end(); ?>

</div>