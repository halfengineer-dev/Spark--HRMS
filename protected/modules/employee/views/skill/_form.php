<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\select2\Select2;
use app\modules\employee\models\Skill;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Skill */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'skill-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    ?>

<div class="col-md-6 offset-md-3">
	<?php
echo $form->errorSummary($model);
?>
<?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
    <?php

    echo $form->field($model, 'skill_id')->widget(Select2::classname(), [
        'data' => Skill::getSkillOptions(),
        'options' => [
            'placeholder' => 'Select skill ...'
        ],
        'pluginOptions' => [
            'allowClear' => true,
            'multiple' => true
        ]
    ]);
    ?>
<?php echo $form->field($model, 'level_id')->textInput() ?>
<div class="form-group text-center">
<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'skill-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>


<?php TActiveForm::end(); ?>

</div>
