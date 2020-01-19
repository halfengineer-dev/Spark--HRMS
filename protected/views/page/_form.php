<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Page */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'page-form',
        'options'=>[
            'class'=>'row'
        ]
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

	<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'	=> 'page-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
