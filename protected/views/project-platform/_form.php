<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ProjectPlatform */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'project-platform-form',
        
    ]);
    ?>



<?php echo $form->field($model, 'type_id')->dropDownList($model->getPlatformOptions(), ['prompt' => '']) ?>

<?php echo $form->field($model, 'repo_url')->textInput(['maxlength' => 256]) ?>	

<?php //echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 		
	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
			
    <?= Html::submitButton((Yii::$app->controller->action->id == 'platform')? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-platform-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
