<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectType */
/* @var $form yii\widgets\ActiveForm */
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>
<header class="card-header">
         <?php echo strtoupper(Yii::$app->controller->action->id= 'add'); ?>
 </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'project-type-form',
        'enableClientValidation' => false,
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

<div class="col-md-6 offset-md-3">

	     <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	
		 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>

	
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>	
<?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
<div class="form-group text-center">
    <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-type-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>
</div>


    <?php TActiveForm::end(); ?>

</div>
