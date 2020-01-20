<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\Item */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'item-form',
          'options'=>[
            'class'=>'row'
        ]
    ]);
?>
<div class="col-md-12">
	<?php
    echo $form->errorSummary($model);
    ?>
</div>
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

	<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
