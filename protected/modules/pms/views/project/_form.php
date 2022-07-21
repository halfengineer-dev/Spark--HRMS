<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Project */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'project-form',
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
 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 128]) ?>
<?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
 		
 <?php //echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'conclusion')->textarea(['rows' => 6]); */ ?>
</div>
	<div class="col-md-3">
	
	 <?php

echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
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
    // 'dateFormat' => 'php:Y-m-d',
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
			 echo $form->field($model, 'client_id')->widget(Select2::classname(), [
			     'data' => $model->getClientOptions(),
			     'options' => [
			         'placeholder' => '---SELECT---'
			      ],
			     'pluginOptions' => [
			         'allowClear' => true
			     ],
			 ]);
			 ?>
	 		
 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '---SELECT---'])  ?>
	 	
	 	<div class = "row">
	 	<div class="col-md-3">
	 	<?php echo $form->field($model, 'track_budget')->checkbox()  ?>
	 	 <?php echo $form->field($model, 'is_public')->checkbox()  ?>
	 	 
	 	</div>
	 	<div class="col-md-4">
	 	 <?php echo $form->field($model, 'git_enabled')->checkbox()  ?>
	 	 
	 	</div>
	 	<div class="col-md-5">
	 	 <?php echo $form->field($model, 'time_tracker_required')->checkbox()  ?>
	 	</div>
	 	</div>	
        <?php
        if (Yii::$app->controller->action->id == 'clone') {
            echo $form->field($model, 'transfer_task')
                ->checkbox()
                ->label('Transfer Task');
        }
        ?>
 		<?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions()) ?>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>		

   <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '---SELECT---']) ?>
		 <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions()) ?>
	 	
	</div>
	<div class="form-group col-md-12 text-right">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>

	</div>

    <?php TActiveForm::end(); ?>

</div>
