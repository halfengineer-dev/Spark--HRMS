<?php
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Record */
/* @var $form yii\widgets\ActiveForm */
?>
    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'record-form'
    ]);

    ?>

<div class="col-md-8 col-md-offset-2">
	<div class="row">
		<div class="col-md-6">
			  <?php
    echo $form->field($model, 'in_time')->widget(TimePicker::classname(), [
        'options' => [
            'placeholder' => 'Enter time'
        ],
        'pluginOptions' => [
            'format' => 'HH:ii',
            'autoclose' => true,
            'showMeridian' => false
        ]
    ]);
    ?> 
		</div>
		<div class="col-md-6">
			 <?php
    echo $form->field($model, 'out_time')->widget(TimePicker::classname(), [
        'options' => [
            'placeholder' => 'Enter time'
        ],
        'pluginOptions' => [
            'format' => 'HH:ii',
            'autoclose' => true,
            'showMeridian' => false
        ]
    ]);
    ?> 
		</div>
	</div>
</div>

<div class="form-group">
	<div class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'record-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
</div>

<?php TActiveForm::end(); ?>

</div>
