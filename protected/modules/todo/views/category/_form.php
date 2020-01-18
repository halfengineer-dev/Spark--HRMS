<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Category */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">  <?php echo strtoupper(Yii::$app->controller->action->id); ?></header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'category-form',
        'options'=>[
            'class'=>'row'
        ]
    ]);

    ?>
    <div class="col-md-6 offset-md-3">

		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 150]) ?>
	 		
	   <div class="form-group text-center">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'category-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
