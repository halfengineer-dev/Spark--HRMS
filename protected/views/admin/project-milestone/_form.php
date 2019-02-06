<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ProjectMilestone */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'project-milestone-form'
    
    ]);
    ?>	
	<?php echo $form->field($model, 'title')->textInput(['maxlength' => 128]) ?>
	 		

	 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
	 		
		 <div class="col-md-6">
		
<?php

echo $form->field($model, 'planned_start_date')->widget(yii\jui\DatePicker::className(), [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'value' => 'Y-m-d',
        'changeMonth' => true,
        'changeYear' => true,
        'startDate' => date('Y-m-d H:i:s'),
        'todayBtn' => true,
        'autoclose' => true
    ]
])?></div>
	<div class="col-md-6">
		
		 <?php

echo $form->field($model, 'planned_end_date')->widget(yii\jui\DatePicker::className(), [
    'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'value' => 'Y-m-d',
        'changeMonth' => true,
        'changeYear' => true,
        'startDate' => date('Y-m-d H:i:s'),
        'todayBtn' => true,
        'autoclose' => true
    ]
])?></div>

<?php if (Yii::$app->controller->action->id == 'update') {?>
    <div class="col-md-6">
    <?php
    echo $form->field($model, 'actual_start_date')->widget(yii\jui\DatePicker::className(), [
        'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            // 'minDate' => 0,
            'value' => 'Y-m-d',
            'changeMonth' => true,
            'changeYear' => true,
            'startDate' => date('Y-m-d H:i:s'),
            'todayBtn' => true,
            'autoclose' => true
        ]
    ])?></div>
	<div class="col-md-6">
		
<?php
    echo $form->field($model, 'actual_end_date')->widget(yii\jui\DatePicker::className(), [
        'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            // 'minDate' => 0,
            'value' => 'Y-m-d',
            'changeMonth' => true,
            'changeYear' => true,
            'startDate' => date('Y-m-d H:i:s'),
            'todayBtn' => true,
            'autoclose' => true
        ]
    ])?></div>


  
<?php }?>



<div class="col-md-6">
<?php echo $form->field($model, 'amount')->textInput() ?>
</div>
	<div class="col-md-6">
<?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
</div>


	<div class="form-group">
		<div class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton(($model->isNewRecord)? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-milestone-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
    </div>
	</div>

<?php TActiveForm::end(); ?>
</div>

