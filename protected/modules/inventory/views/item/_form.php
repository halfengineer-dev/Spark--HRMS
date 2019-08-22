<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\Item */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 //'layout' => 'horizontal',
						'id'	=> 'item-form',
						]);
						
						
echo $form->errorSummary($model);	
?>

<div class="col-md-6">
	<?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	<div class="row">
		<div class="col-md-6">
			<?php echo $form->field($model, 'min_threshold')->textInput() ?>
		</div>
		<div class="col-md-6">
			<?php echo $form->field($model, 'max_threshold')->textInput() ?>
		</div>
	</div>
	
	<?php echo $form->field($model, 'current_stock')->textInput()  ?>
</div>
<div class="col-md-6">
	<?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => ''])  ?>
	
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>	
	 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>	


</div>


	 		
 <div class="form-group">
		<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
