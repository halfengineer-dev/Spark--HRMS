<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use app\modules\pms\models\Agreement;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Template */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'template-form',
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
	<div class="row">
		<div class="col-md-7">
     <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
     <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); */ ?>
     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
     <?php if(User::isAdmin()){?>
           <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      <?php }?>    
      
      <div class="col-md-4">
				<p class="help-block" align="left">Allowed templete keys are:</p>
				<ul>
		<?php
foreach (Agreement::getKeys() as $key => $value) {
    echo "<li> {{$key}} => $value ";
}
?>

</ul>
			</div>
		</div>
		<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'template-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
</div>