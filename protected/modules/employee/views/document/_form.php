<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Document */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'document-form',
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
	<div class="col-md-8 offset-2">
       <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>

     <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions())  ?>
     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>


    <?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
     <?php }?>  

                <?php

                echo $form->field($model, 'content')->widget(app\components\TRichTextEditor::class, [
                    'options' => [
                        'rows' => 6
                    ],
                    'preset' => 'basic'
                ]); // $form->field($model, 'content')->textarea(['rows' => 6]); ?>
</div>
<?php //echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
<div class="form-group col-md-12 text-center">
<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'document-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
