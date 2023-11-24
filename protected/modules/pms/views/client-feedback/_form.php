<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use app\modules\tails\widgets\SpeechWidget;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ClientFeedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
      <?php echo strtoupper(Yii::$app->controller->action->id); ?>
 </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'client-feedback-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-9">
       <?php echo  $form->field($model, 'content')->widget ( SpeechWidget::class, [  'type' => SpeechWidget::TYPE_TEXTAREA,'options' => [ 'rows' => 6 ]] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
    </div>
	<div class="col-md-3">
      <?php if(User::isAdmin()){?>   <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
    <?php }?>    
    <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
    </div>

	<div class="form-group text-right col-md-12">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'client-feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
  	</div>
    <?php TActiveForm::end(); ?>

</div>
