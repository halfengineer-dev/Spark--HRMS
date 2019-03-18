<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\range\RangeInput;

/* @var $this yii\web\View */
/* @var $model app\modules\training\models\Feedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 'layout' => 'horizontal',
					 'id'	=> 'feedback-form',
						]);
						
						
echo $form->errorSummary($model);	
?>




<?php
 echo $form->field($model, 'knowledge')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
    // 'addon' => ['append' => ['content' => '<i class="fas fa-star"></i>']]
 ]);
	 ?>
		
	 		
<?php
 echo $form->field($model, 'content')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
    // 'addon' => ['append' => ['content' => '<i class="fas fa-star"></i>']]
 ]);
	 ?>
		

		<?php
 echo $form->field($model, 'communication')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
    // 'addon' => ['append' => ['content' => '<i class="fas fa-star"></i>']]
 ]);
	 ?>
		
	 		
<?php
 echo $form->field($model, 'confidence')->widget(RangeInput::classname(), [
     'options' => ['placeholder' => '(0 - 10)'],
     'html5Container' => ['style' => '90%'],
     'html5Options' => ['min' => 0, 'max' => 10],
    // 'addon' => ['append' => ['content' => '<i class="fas fa-star"></i>']]
 ]);
	 ?>





		 <?php echo  $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comment')->textarea(['rows' => 6]); */ ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'training_id')->dropDownList($model->getTrainingOptions(), ['prompt' => '']) ?>
	 		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
