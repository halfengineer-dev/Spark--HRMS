<?php
use app\components\TActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\SkillProject */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
       // 'layout' => 'horizontal',
        'id' => 'skill-project-form',
        'options'=>[
             'class'=>'row'
         ]
    ]);
?>
    <div class="col-md-6 offset-md-3">
        <?php
   echo $form->errorSummary($model);
    ?>
         <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '',"disabled" => "disabled"]) ?>
   <?php

echo $form->field($model, 'skill_id')->widget(Select2::classname(), [
    'data' => \app\modules\pms\models\SkillProject::getSkillOptions($_GET['id']),
    'options' => [
        'placeholder' => 'Select skill ...'
    ],
    'pluginOptions' => [
        'allowClear' => true,
        'multiple' => true
    ]
]);
?>
 <?php echo $form->field($model, 'skill_level')->textInput() ?>
 <div class="form-group text-center">
<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'skill-project-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>
    </div>
<?php TActiveForm::end(); ?>

</div>
