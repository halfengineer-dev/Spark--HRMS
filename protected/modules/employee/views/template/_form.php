<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use app\modules\employee\models\Document;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Template */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
       // 'layout' => 'horizontal',
        'id' => 'template-form'
    ]);

    //echo $form->errorSummary($model);
    ?>



<div class="col-md-8">

		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 		


		 <?php

echo $form->field($model, 'content')->widget(app\components\TRichTextEditor::className(), [
    'options' => [
        'rows' => 6
    ],
    'preset' => 'basic'
]); ?>
	 		


		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions())  ?>
	 		


		 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>		
</div>
<div class="col-md-4">
	<p class="help-block" align="left">Allowed templete keys are:</p>
	<ul>
		<?php

foreach (Document::getKeys() as $key => $value) {
    echo "<li> {{$key}} => $value ";
}
?>
</ul>
</div>
	   <div class="form-group">
		<div
			class="col-md-12 bottom-admin-button btn-space-bottom text-left">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'template-form-submit','class' => $model->isNewRecord ? 'btn btn-lg btn-success' : 'btn btn-lg btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>

