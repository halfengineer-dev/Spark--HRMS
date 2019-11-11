<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo Yii::t("app","Project Status") ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'project-status-form'
    ]);

    echo $form->errorSummary($model);

    ?>
   <div class="col-md-12">
		<div class="row">
			<div class="col-md-9">
	   <?php
    echo $form->field($model, 'work_time')->widget(TimePicker::className(), [
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'showMeridian' => false,
            'autoclose' => true,
            'startDate' => date('Y-m-d')
        ]
    ]);
    ?>
    
     <?php echo  $form->field($model, 'work_done')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'mini' ] ); //$form->field($model, 'work_done')->textarea(['rows' => 6]); ?>
	 </div>
			<div class="col-md-3">
    
	 <?php
echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control',
        'disabled' => true
    ],
    'clientOptions' => [
        // 'minDate' => 0,

        'changeMonth' => false,
        'changeYear' => false
    ]
])?>
	 	</div>
		</div>

		<div class="form-group">
			<div
				class="col-md-3 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-status-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
  
	  <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>
	</div>

    <?php TActiveForm::end(); ?>

</div>
</div>
