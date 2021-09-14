<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\date\DatePicker;
use yii\helpers\Html;
use app\modules\attendance\models\LeaveRequest;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\LeaveRequest */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
$form = TActiveForm::begin([
    'id' => 'leave-request-form',
    'options' => [
        'class' => 'row'
    ]
]);

?>

   <div class="col-md-9">
   <h3> Balance Leaves: <?= LeaveRequest::getBalanceLeaveDays();?></h3>
      <?php
    echo $form->field($model, 'start_date')->widget(DatePicker::class, [
        'options' => [
            'class' => 'form-control',
            'autocomplete' => 'off',
            'placeholder' => 'Click inside! to select multiple dates.'
        ],
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'multidate' => true,
            'startDate' => date('d-m-Y H:i', time())
        ]
    ])?>
      <?php //echo $form->field($model, 'is_shortleave')->checkbox() ?>
      <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); ?>
   </div>
	<div class="col-md-3">
      <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
      <?php echo $form->field($model, 'is_halfday')->checkbox()//$form->field($model, 'is_halfday')->widget(kartik\widgets\SwitchInput::class,[]) ?>
   </div>
   <?php if(User::isAdmin()){?>  <?php //echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
   <?php }?>        
   <div class="form-group col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'leave-request-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
      </div>
   
   <?php TActiveForm::end(); ?>
</div>