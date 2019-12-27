<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Category */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">  <?php echo strtoupper(Yii::$app->controller->action->id); ?></header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'category-form'
    ]);

    ?>

		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 150]) ?>
	 		
	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-center">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'category-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
