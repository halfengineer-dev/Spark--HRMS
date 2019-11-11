<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Page */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'page-form'
    ]);
    ?>

<div class="col-md-9">
        <?php echo $form->field($model, 'title')->textInput() ?>
         <?php

echo $form->field($model, 'description')->widget(TRichTextEditor::class, [
            'options' => [
                'rows' => 12
            ],
            'preset' => 'full'
        ]);

        ?>
       
</div>
	<div class="col-md-3">
   
        <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
         <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
   
	</div>

	<div class="form-group">
		<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'	=> 'page-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
