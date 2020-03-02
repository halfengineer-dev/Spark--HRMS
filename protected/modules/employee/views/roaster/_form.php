

<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Roaster */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
$form = TActiveForm::begin([
    // 'layout' => 'horizontal',
    'id' => 'roaster-form',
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
      <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '', 'disabled' => true]) ?>
      <div class="row">
			<div class="col-md-6">	
            <?php
            echo $form->field($model, 'start_time')->widget(TimePicker::classname(), [
                'options' => [
                    'placeholder' => 'Enter time'
                ],
                'pluginOptions' => [
                    'format' => 'HH:ii',
                    'autoclose' => true,
                    'showMeridian' => false
                ]
            ]);
            ?> 
         </div>
			<div class="col-md-6">	
            <?php
            echo $form->field($model, 'end_time')->widget(TimePicker::classname(), [
                'options' => [
                    'placeholder' => 'Enter time'
                ],
                'pluginOptions' => [
                    'format' => 'HH:ii',
                    'autoclose' => true,
                    'showMeridian' => false
                ]
            ]);

            ?> 
         </div>
		</div>
		<div class="row">
			<div class="col-md-6">	
            <?php
            echo $form->field($model, 'lunch_start_time')->widget(TimePicker::classname(), [
                'options' => [
                    'placeholder' => 'Enter time'
                ],
                'pluginOptions' => [
                    'format' => 'HH:ii',
                    'autoclose' => true,
                    'showMeridian' => false
                ]
            ]);
            ?> 
         </div>
			<div class="col-md-6">	
            <?php
            echo $form->field($model, 'lunch_end_time')->widget(TimePicker::classname(), [
                'options' => [
                    'placeholder' => 'Enter time'
                ],
                'pluginOptions' => [
                    'format' => 'HH:ii',
                    'autoclose' => true,
                    'showMeridian' => false
                ]
            ]);
            ?> 
         </div>
		</div>
      <?php echo $form->field($model, 'working_hours')->textInput(['maxlength' => 128]) ?>
      <div class="row">
			<div class="col-sm-6"><?php echo $form->field($model, 'working_in_night_shift')->checkbox() ?></div>
			<div class="col-sm-6"> <?php echo $form->field($model, 'is_on_site')->checkbox()//$form->field($model, 'is_on_site')->widget(kartik\widgets\SwitchInput::class,[]) */ ?>
         </div>
		</div>
	</div>
	<div class="col-md-6">
      <?php echo $form->field($model, 'leaves_allowed')->textInput(['maxlength' => 128]) ?>
     
      <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
      <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>		
      <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) ?>
  	 <div class="row">
			<div class="col-sm-6">  <?php echo $form->field($model, 'no_saturday_working')->checkbox() ?></div>
			<div class="col-sm-6"> <?php echo $form->field($model, 'time_tracking_required')->checkbox()//$form->field($model, 'working_in_night_shift')->widget(kartik\widgets\SwitchInput::class,[]) */ ?>
         </div>
		</div>
   </div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'roaster-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>

