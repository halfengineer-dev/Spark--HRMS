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
         'options'=>[
             'class'=>'row'
         ]
    ]);
    ?>
<div class="col-md-12">
<?php  echo $form->errorSummary($model);
    ?>
</div>
<div class="col-md-6">
	<?php echo $form->field($model, 'is_scope')->checkbox(['checked' => 'true'])->label("Enable Scope")?>
	 	
		 <?php echo $form->field($model, 'is_terms')->checkbox(['checked' => 'true'])->label("Enable Terms") ?>
	 		
		 <?php echo $form->field($model, 'is_confidential')->checkbox(['checked' => 'true'])->label("Enable Confidential") ?>
	 		
		 <?php echo $form->field($model, 'is_warranty')->checkbox(['checked' => 'true'])->label("Enable Warranty") ?>
	 		
		 <?php echo $form->field($model, 'is_liability')->checkbox(['checked' => 'true'])->label("Enable Liability") ?>

		 <?php echo $form->field($model, 'is_parties')->checkbox(['checked' => 'true'])->label("Enable Parties") ?>
</div>
<div class="col-md-6">
	 <?php echo $form->field($model, 'is_mediation')->checkbox(['checked' => 'true'])->label("Enable Mediation") ?>
		 <?php echo $form->field($model, 'is_miscellaneous')->checkbox(['checked' => 'true'])->label("Enable Miscellaneous") ?>
	 	
		 <?php echo $form->field($model, 'is_payment')->checkbox(['checked' => 'true'])->label("Enable Payment") ?>
	 	<?php echo $form->field($model, 'is_task')->checkbox(['checked' => 'true'])->label("Enable Task") ?>
	 	
		 <?php echo $form->field($model, 'is_deliverable')->checkbox(['checked' => 'true'])->label("Enable Deliverable") ?>
</div>
<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Next') : Yii::t('app', 'Update'), ['id'=> 'agreement-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

    <?php TActiveForm::end(); ?>

</div>
