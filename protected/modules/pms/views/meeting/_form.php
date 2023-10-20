<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Meeting */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
    <?php

    echo strtoupper(Yii::$app->controller->action->id);
    ?>
  </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'meeting-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">
    <?php

    echo $form->errorSummary($model);
    ?></div>

	<div class="col-sm-9">
<?php

echo $form->field($model, 'title')->textInput([
    'maxlength' => 255
])?>
<?php

echo $form->field($model, 'description')->widget(app\components\TRichTextEditor::className(), [
    'options' => [
        'rows' => 6
    ],
    'preset' => 'basic'
]); // $form->field($model, 'description')->textarea(['rows' => 6]); ?>

<?php

echo $form->field($model, 'client_id')->dropDownList($model->getMeetingOptions(), [
    'prompt' => 'Select..'
])?>
</div>
	<div class="col-sm-3">

	 <?php

echo $form->field($model, 'date')->widget(\kartik\datetime\DateTimePicker::classname(), [
    'options' => [
        'readOnly' => true
    ],
    'convertFormat' => false,
    'pluginOptions' => [
        'autoclose' => true,
        'todayBtn' => true,
        'startDate' => date('Y-m-d H:i:s'),
        'endDate' => date('Y-m-d', strtotime('+60 days')),
        'todayHighlight' => true
    ]
]);
?>
 <?php

echo $form->field($model, 'room_id')->dropDownList($model->getRoomOptions(), [
    'prompt' => ''
])?>

<?php

echo $form->field($model, 'priority_id')->dropDownList($model->getPriorityOptions(), [
    'prompt' => ''
])?>

	  <?php

echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), [
    'prompt' => ''
])?>
<?php

if (User::isAdmin()) {
    ?>	 <?php

    echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), [
        'prompt' => ''
    ])?>
	 <?php
}
?>

 <?php

echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), [
    'disabled' => true
])?>

</div>

	<div class="form-group col-md-12 text-right">
		<?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'meeting-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
    </div>
<?php

TActiveForm::end();
?>

</div>
