<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectType */
/* @var $form yii\widgets\ActiveForm */
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>
<header class="panel-heading">
         <?php echo strtoupper(Yii::$app->controller->action->id= 'add'); ?>
 </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 //'layout' => 'horizontal',
						'id'	=> 'project-type-form',
                        'enableClientValidation' => false
						]);
						
						
//echo $form->errorSummary($model);	
?>
<div class="col-md-3">
	<?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>	
</div>
<div class="col-md-9">
	 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
</div>
<?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
<div class="form-group">
	<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-type-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
