<?php
use app\components\TActiveForm;
use app\models\User;
use app\modules\tails\widgets\SpeechWidget;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Issue */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'issue-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    // echo $form->errorSummary($model);
    ?>

   	<div class="col-md-9">
      <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
      		 <?php echo  $form->field($model, 'description')->widget ( SpeechWidget::class, [  'type' => SpeechWidget::TYPE_TEXTAREA,'options' => [ 'rows' => 6 ]]); //$form->field($model, 'agenda')->textarea(['rows' => 6]); ?>
      		  <?php echo  $form->field($model, 'steps_to_reproduce')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
	</div>

	<div class="col-md-3">
		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		
        <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>
	 
	          <?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions(), ['prompt' => '']) ?>	
	 
	   <?php echo $form->field($model, 'url')->textInput(['maxlength' => 255]) ?>
	 
	  <?php echo $form->field($model, 'frequency')->dropDownList($model->getFrequencyOptions()) ?>	
	  
	



		 <?php //echo $form->field($model, 'test_request_id')->dropDownList($model->getTestRequestOptions(), ['prompt' => '']) ?>
	 		

</div>
	<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'issue-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
 <?php TActiveForm::end(); ?>

</div>
