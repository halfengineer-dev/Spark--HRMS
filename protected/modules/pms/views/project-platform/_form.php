<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectPlatform */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'project-platform-form',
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
	<div class="col-md-6">
     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '--SELECT---']) ?>
        <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','disabled'=>'disabled']) ?>
</div>
	<div class="col-md-6">
         <?php echo $form->field($model, 'node_id')->dropDownList($model->getNodeOptions(), ['prompt' => '']) ?>
         <?php echo $form->field($model, 'repo_url')->textInput(['maxlength' => 256]) ?>
    <?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
     <?php }?>    
</div>
	<div class="form-group text-right col-md-12">
            <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-platform-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
     </div>
 <?php TActiveForm::end(); ?>

</div>
