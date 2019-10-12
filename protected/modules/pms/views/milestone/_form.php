<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Milestone */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'milestone-form'
    ]);

    echo $form->errorSummary($model);
    ?>

<div class="col-md-9">

	     <?php echo $form->field($model, 'code')->textInput() ?>
	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 128]) ?>
	 	
		 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );?>
	 		

	</div>
	<div class="col-md-3">

 <?php echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '','disabled'=>'disabled']) ?>
	<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		
			<?php echo $form->field($model, 'currency_type_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => '']) ?>
	 		<?php echo $form->field($model, 'amount')->textInput() ?>
	 		<?php echo $form->field($model, 'is_extended')->checkbox()  ?>
	 		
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
	 			</div>

	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'milestone-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
