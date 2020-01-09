<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\date\DatePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\LeaveRequest */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'leave-request-form'
    ]);

    // echo $form->errorSummary($model);
    ?>





		 <?php //echo  $form->field($model, 'start_date')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'start_date')->textarea(['rows' => 6]); ?>
	 		


		 <?php
/*
 * echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class,
 * [
 * //'dateFormat' => 'php:Y-m-d',
 * 'options' => [ 'class' => 'form-control' ],
 * 'clientOptions' =>
 * [
 * //'minDate' => 0,
 * 'changeMonth' => true,'changeYear' => true ] ])
 */
?>
 <div class="col-md-9">
	 		<?php

    echo $form->field($model, 'start_date')->widget(DatePicker::class, [

        'options' => [
            'class' => 'form-control',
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


	<?php if(User::isAdmin()){?>	 <?php //echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>		


	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'leave-request-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
