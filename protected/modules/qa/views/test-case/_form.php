<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\TestCase */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        //'layout' => 'horizontal',
        'id' => 'test-case-form',
           'options'=>[
            'class'=>'row'
        ]
    ]);
    ?>
   <div class="col-md-6 offset-md-3">
    <?php
		 echo $form->errorSummary($model);
    ?>
      <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
	<?php /*echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
	<?php echo  $form->field($model, 'expected_result')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'expected_result')->textarea(['rows' => 6]); ?>
	 <?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions(), ['prompt' => '']) ?>
	  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	  <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => '']) ?>
	 		
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		
 <div class="form-group text-center">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'test-case-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
