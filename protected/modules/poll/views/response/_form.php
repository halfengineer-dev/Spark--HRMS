<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use app\modules\poll\models\Response;

/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\Response */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
  <?php echo strtoupper(Yii::$app->controller->action->id); ?>
  </header>
<div class="card-body">

    <?php 
$form = TActiveForm::begin([
		'id'	=> 'response-form',
		'options'=>[
			'class'=>'row'
		]
						]);
?>
<div class="col-md-12">
<?php echo $form->errorSummary($model);	
?></div>
<div class="col-md-6 offset-md-3">

     <?php echo $model->question->question?>
     
     <?php  echo $form->field($model, 'answer')->radioList(Response::getQuestionOptions($model->question_id), ['prompt' => '']) ->label(false) ?>
     

<?php if( isset($question) && !$question->closed() ){?>
	   <div class="form-group text-center">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'response-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   
	</div>
<?php }?>
</div>
    <?php TActiveForm::end(); ?>

</div>
