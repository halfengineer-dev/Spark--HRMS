<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Request */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'request-form',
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

	<div class="col-md-9">

 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	 		<?php
    echo $form->field($model, 'description')->widget(app\components\TRichTextEditor::className(), [
        'options' => [
            'rows' => 6
        ],
        'preset' => 'basic'
    ]);
    ?>
	<?php echo $form->field($model, 'build_path')->textInput(['maxlength' => 255]) ?>
	  <?php echo  $form->field($model, 'build_access')->textarea(['rows' => 6]); ?>
	  <div class="row">
	  	<div class="col-md-6">
	  	  <?php

    echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d', strtotime('+30 days')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
	  	</div>
	  	<div class="col-md-6">
	  	
	  		 <?php

    echo $form->field($model, 'planned_end_date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d'),
            'maxDate' => date('Y-m-d', strtotime('+30 days')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
	  	
	  	</div>
	  </div>
	   
	 	
	 		
	 	</div>
	<div class="col-md-3">
	
	  <?php //echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '', 'disabled' => true]) ?>
	 
         <?php
        echo $form->field($model, 'estimated_time')->widget(TimePicker::classname(), [
            'options' => [
                'placeholder' => 'Enter estimated time...'
            ],
            'pluginOptions' => [
                'format' => 'HH:ii',
                'autoclose' => true,
                'showMeridian' => false,
                'defaultTime' => '00:30'
            ]
        ]);
        ?> 
        
	 <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => '']) ?>
	
	 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
		  <?php echo $form->field($model, 'test_plan_id')->dropDownList($model->getTestPlanOptions()) ?>
		   <?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions(), ['prompt' => '']) ?>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>
  
   <?php //echo $form->field($model, 'progress_id')->dropDownList($model->getProgressOptions(), ['prompt' => '']) ?>
	 		
    <?php //echo  $form->field($model, 'result')->dropDownList($model->getResultOptions(), ['prompt' => '']) ?>
	 		
<?php //echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions(), ['prompt' => '']) ?>
	 			</div>

	<div class="form-group col-md-12 text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'request-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
  
	</div>

    <?php TActiveForm::end(); ?>

</div>
