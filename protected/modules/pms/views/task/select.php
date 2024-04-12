<?php
use app\models\User;
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;
use app\modules\qa\models\Issue;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">

		<div class="task-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix card">
		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'task-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    // echo $form->errorSummary($model);
    ?>
<div class="col-md-9">

	
		 <?php echo $form->field($model, 'title',['errorOptions' => ['encode' => false]])->textInput(['maxlength' => 256]) ?>
	 		


		 <?php

echo $form->field($model, 'description')->widget(app\components\TRichTextEditor::className(), [
    'options' => [
        'rows' => 6
    ],
    'preset' => 'basic'
]);
?>
	<div class="row">
					<div class="col-sm-6">
			 <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','disabled' => (!empty($model->project_id))? true : false]) ?>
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
	<?php if(User::isAdmin()){?> 		
 <?php echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'conclusion')->textarea(['rows' => 6]); */ ?>
 <?php }?>	
 
 	<?php echo $form->field($model, 'git_commit_required')->checkbox()?>
	</div>
			<div class="col-md-3">
			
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
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>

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
    <?php echo $form->field($model,'responsible_user_id')->dropDownList($model->getAssignToOptions(), ['prompt' => '---Select---','value' => ($issue && !empty($issue->testRequest->created_by_id)) ? $issue->testRequest->created_by_id : ''] ) ?>
    
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '--SELECT--']) ?>
	     <?php echo $form->field($model,'assign_to_id')->dropDownList($model->getAssignToOptions($model->project_id)) ?>
		 <?php }?>		

        <?php echo $form->field($model, 'milestone_id')->dropDownList($model->getMilestoneOptions()) ?>


		 <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => '---Select---'])  ?>
	 
		 <?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions()) ?>
		 
	 			</div>

			<div class="col-md-12 text-end">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'task-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	

    <?php TActiveForm::end(); ?>

</div>
	</div>