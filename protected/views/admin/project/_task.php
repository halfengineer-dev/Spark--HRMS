<?php
use app\components\TActiveForm;
use app\models\ProjectPlatform;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\models\Task */

/* $this->title = Yii::t('app', 'Add'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        '#'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $project,
    'url' => $project->getUrl()
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');

?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-heading">
	  <?= \app\components\PageHeader::widget(['model'=> $project , 'showActions' => false]); ?>
	  
   </div>


		<div class="panel-body">

			<header class="panel-heading">
                 <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
               </header>

<?php
$form = TActiveForm::begin([
    'id' => 'task-form'
]);
?>


<div class="col-md-8">
	
	    <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
	    
	    <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 9 ],'preset' => 'basic' ] );?>
</div>
			<div class="col-md-4">
				<div class="row">
					<div class="col-md-6">

		
		<?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
</div>

					<div class="col-md-6">
   <?php echo $form->field($model, 'platform_id')->dropDownList(ProjectPlatform::getPlatformOptions(), ['prompt' => ''])  ?>
 </div>
				</div>

			</div>

			<div class="col-md-4">
				<div class="row">
					<div class="col-md-6">
		<?php echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions(), ['prompt' => '']) ?>
		<?php

echo $form->field($model, 'start_date')->widget(yii\jui\DatePicker::className(), [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'value' => 'Y-m-d',
        'changeMonth' => true,
        'changeYear' => true,
        'startDate' => date('Y-m-d'),
        'todayBtn' => true,
        'autoclose' => true
    ]
])?>
		
</div>

					<div class="col-md-6">
	<?php echo $form->field($model, 'estimated_time')->widget(\pheme\jui\DateTimePicker::className(), ['timeOnly' => true]);?>
		
		<?php
/*
 * echo $form->field($model, 'estimated_time')->widget(TimePicker::className(), [
 * 'name' => 'estimated_time',
 * 'pluginOptions' => [
 * 'showMeridian' => false,
 * 'defaultTime' => date('02:00')
 * ],
 * 'addonOptions' => [
 * 'asButton' => true,
 * 'buttonOptions' => [
 * 'class' => 'btn btn-success'
 * ]
 * ]
 * ])
 */
?>

<?php

echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::className(), [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'value' => 'Y-m-d',
        'changeMonth' => true,
        'changeYear' => true,
        'startDate' => date('Y-m-d'),
        'todayBtn' => true,
        'autoclose' => true
    ]
])?>

 </div>
				</div>
<?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getTeamUsers(), ['prompt' => '']) ?>
			</div>
			<div class="col-md-6">
		<?= (Yii::$app->controller->action->id=='update') ? $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ):''; //$form->field($model, 'conclusion')->textarea(['rows' => 6]);  ?>
	</div>
			<div class="form-group clearfix">
				<div class="col-md-12 text-right">
	<?= Html::a('Skip' , ['/project/invitation/'.$model->project_id ],['class' =>  'btn btn-default']);?>
    <?= Html::submitButton(Yii::t('app', 'Save') , ['id'=> 'task-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
   	<?= Html::submitButton(Yii::t('app', 'Save More'), ['id'=> 'task-form-submit2','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary',  'name' => 'save-page', 'value' => 'more']) ?>
    </div>
			</div>
<?php TActiveForm::end(); ?>
	</div>
	</div>
</div>




