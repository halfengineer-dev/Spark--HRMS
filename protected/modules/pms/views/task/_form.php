<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;
use app\modules\tails\widgets\SpeechWidget;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */
/* @var $form yii\widgets\ActiveForm */

?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php
$form = TActiveForm::begin([
    'id' => 'task-form',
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
	<div class="required"><label for="task-title">Title </label></div>
     <div class="position-relative">
         <?php echo $form->field($model, 'title',['errorOptions' => ['encode' => false]])->widget(SpeechWidget::class,['options'=>['maxlength' => 256]])->label(false) ?> 
</div>
         <div class="mt-4">
      <?php
    echo $form->field($model, 'description')->widget(app\components\TRichTextEditor::className(), [
        'options' => [
            'rows' => 6
        ],
        'preset' => 'basic'
    ]);
    ?>
 </div>
      <div class="row">
			<div class="col-sm-6">
            <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['disabled' => !User::hasRankGreaterThan(10000)]); ?>
         </div>
			<div class="col-sm-6">
	    <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
         </div>
		</div>
		<div class="row">
			<div class="col-sm-6">
			   <?php echo $form->field($model, 'test_request_id')->textInput(['maxlength' => 256])?>

         </div>
			<div class="col-sm-6">
      <?php echo $form->field($model, 'duplicate_id')->textInput(['maxlength' => 256]) ?>
         </div>
		</div>
		
		<?php echo $form->field($model, 'git_commit_required')->checkbox()?>
	</div>
	<div class="col-md-3">
   	<?php if($model->isNewRecord || User::hasRankGreaterThan(9000)){?>
             <?php
        echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::class, [
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'minDate' => date('Y-m-d'),
                'changeMonth' => true,
                'changeYear' => true
            ]
        ])?>


             <?php
        echo $form->field($model, 'planned_end_date')->widget(yii\jui\DatePicker::class, [

            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'minDate' => date('Y-m-d'),
                'maxDate' => $model->milestone ? $model->milestone->planned_end_date: date('Y-m-d', strtotime('+7 days')),
                'changeMonth' => true,
                'changeYear' => true
            ]
        ])?>
            <?php }?>
                  <?php
                echo $form->field($model, 'estimated_time')->widget(TimePicker::classname(), [
                    'options' => [
                        'placeholder' => 'Enter estimated time...'
                    ],
                    'pluginOptions' => [
                        'format' => 'HH:ii',
                        'autoclose' => true,
                        'showMeridian' => false,
                        'defaultTime' => '00:00'
                    ]
                ]);
                ?> 

  <?php if(User::isAdmin()){?> 
       <?php echo $form->field($model,'assign_to_id')->dropDownList($model->getAssignToOptions(),['disabled' => !User::hasRankGreaterThan(10000)]) ?>
        <?php echo  $form->field($model, 'conclusion')->textarea(['rows' => '6']);?>
               <?php }?>     
           <?php if($model->project->git_enabled){?>
                 <?php echo $form->field($model,'responsible_user_id')->dropDownList($model->getAssignToOptions(), ['prompt' => '---Select---']) ?>
          <?php }?>
        <?php echo $form->field($model, 'milestone_id')->dropDownList($model->getMilestoneOptions()) ?>

            <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => '---Select---'])  ?>
            
             <?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions()) ?>
      <?php if(User::isAdmin()){?>   <?php // echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
      <?php }?>     

     
   </div>
	<div class="form-group col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'task-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
