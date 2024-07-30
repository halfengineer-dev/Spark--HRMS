<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
  <?php echo strtoupper(Yii::$app->controller->action->id); ?>
 </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'agreement-form',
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
	<div class="col-md-12">
    <?php

    echo $form->field($model, 'content')->widget(app\components\TRichTextEditor::className(), [
        'options' => [
            'rows' => 12
        ],
        'preset' => 'basic',
        'clientOptions' => [
            'allowedContent' => true,
            'fullPage' => true,
            'extraPlugins' => 'docprops'
        ]
    ]);
    ?>
    </div>
	<div class="form-group col-md-12 text-end">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Next') : Yii::t('app', 'Update'), ['id'=> 'agreement-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

    <?php TActiveForm::end(); ?>

</div>
