<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use app\modules\poll\models\Response;

/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\Response */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 'layout' => 'horizontal',
						'id'	=> 'response-form',
						]);
						
echo $form->errorSummary($model);	
?>

     <?php echo $model->question->question?>
	 		
	 		     <?php //echo $form->field($postModel, 'option_1')->radioList($postModel->getQuestionOptions($model->question->id), ['prompt' => '']) ->label(false) ?>
	 		
     <?php  //echo $form->field($model, 'answer')->radioList($model->getQuestionOptions(), ['prompt' => '']) ->label(false) ?>
     
     <?php  echo $form->field($model, 'answer')->radioList(Response::getQuestionOptions($model->question_id), ['prompt' => '']) ->label(false) ?>
     
      
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		


		 <?php //echo $form->field($model, 'question_id')->dropDownList($model->getQuestionOptions(), ['prompt' => '']) ?>
	 		

<?php if( isset($question) && !$question->closed() ){?>
	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'response-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>
<?php }?>
    <?php TActiveForm::end(); ?>

</div>
