<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\UserStatus */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'user-status-form'
    ]);

    echo $form->errorSummary($model);
    ?>





<div class="col-md-6">

	
		 <?php

echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control',
        'disabled' => true
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d', strtotime('+30 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
	 	
       
		 <?php echo  $form->field($model, 'work_done')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_done')->textarea(['rows' => 6]); ?>

		 <?php //echo  $form->field($model, 'work_pending')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'work_pending')->textarea(['rows' => 6]); */ ?>

		
	 		

	</div>
	<div class="col-md-6">
		<div class="row">
			<div class="col-sm-6">
	 		  <?php
    echo $form->field($model, 'work_time')->widget(TimePicker::className(), [
        'disabled' => true,
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'showMeridian' => false,
            'autoclose' => true,
            'startDate' => date('Y-m-d')
        ]
    ]);
    ?>  
	 		
	 		</div>
			<div class="col-sm-6">
	 				
		<?php
echo $form->field($model, 'extra_time')->widget(TimePicker::className(), [
    'pluginOptions' => [
        'format' => 'yyyy-mm-dd',
        'todayHighlight' => true,
        'showMeridian' => false,
        'autoclose' => true,
        'startDate' => date('Y-m-d')
    ]
]);
?>  
	 		
	 			</div>
		</div>

	     <?php echo  $form->field($model, 'extra_work')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'extra_work')->textarea(['rows' => 6]); */ ?>
		

		 <?php /*echo $form->field($model, 'final_time')->textInput() */ ?>
	 		


	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		


		 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 			</div>




	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'user-status-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
