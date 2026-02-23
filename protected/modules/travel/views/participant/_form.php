<?php
use app\components\TActiveForm;
use app\models\User;
use app\modules\travel\models\Request;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Participant */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'layout' => TActiveForm::LAYOUT_HORIZONTAL,
    'id' => 'participant-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
                  <?php echo $form->field($model, 'name')->textInput(['maxlength' => 256]) ?>
                              <?php echo  $form->field($model, 'purpose')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); ?>
                            	<?php if (!Yii::$app->request->get('route_id')) { ?>
			  <?php
                                echo $form->field($model, 'route_id')->dropDownList(Request::getRouteOptions($model->request_id), [
                                    'prompt' => 'Select Route'
                                ])?>
  <?php }?> 
                              <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => ''])  ?>
                        <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>                        <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                  <div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'participant-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>