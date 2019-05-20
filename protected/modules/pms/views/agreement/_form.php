<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'agreement-form'
    ]);

    echo $form->errorSummary($model);
    ?>

<div class="col-md-6">
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	 	
		 <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
	 		
		<?php echo $form->field($model, 'client_id')->dropDownList($model->getClientOptions(), ['prompt' => '']) ?>

	</div>
	<div class="col-md-6">

		 <?php echo $form->field($model, 'is_scope')->checkbox()->label("Enable Scope")?>
	 	
		 <?php echo $form->field($model, 'is_terms')->checkbox()->label("Enable Terms") ?>
	 		
		 <?php echo $form->field($model, 'is_confidential')->checkbox()->label("Enable Confidential") ?>
	 		
		 <?php echo $form->field($model, 'is_warranty')->checkbox()->label("Enable Warranty") ?>
	 		
		 <?php echo $form->field($model, 'is_liability')->checkbox()->label("Enable Liability") ?>

		 <?php echo $form->field($model, 'is_parties')->checkbox()->label("Enable Parties") ?>
	 	
		 <?php echo $form->field($model, 'is_mediation')->checkbox()->label("Enable Mediation") ?>
		 <?php echo $form->field($model, 'is_miscellaneous')->checkbox()->label("Enable Miscellaneous") ?>
	 	
		 <?php echo $form->field($model, 'is_payment')->checkbox()->label("Enable Payment") ?>
	 	<?php echo $form->field($model, 'is_task')->checkbox()->label("Enable Task") ?>
	 	
		 <?php echo $form->field($model, 'is_deliverable')->checkbox()->label("Enable Deliverable") ?>
	
	 			</div>

	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'agreement-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
