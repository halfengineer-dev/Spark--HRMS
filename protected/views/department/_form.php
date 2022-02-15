<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Department */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'department-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
<div class="col-md-6">
     <?php echo $form->field($model, 'title')->textInput(['maxlength' => 32]) ?>
      <?php echo $form->field($model, 'email')->textInput(['maxlength' => 255]) ?>
      <?php echo $form->field($model, 'parent_id')->dropDownList($model->getDepartmentOptions(), ['prompt' => '']) ?>
     <?php if(User::isAdmin()){?>    <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
     <?php }?>
</div>
	<div class="col-md-6">
    <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
    <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) ?>
</div>
	<div class="form-group text-right col-md-12">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'department-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	
 <?php TActiveForm::end(); ?>

</div>
