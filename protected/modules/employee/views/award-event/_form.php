<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\AwardEvent */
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

    'id' => 'award-event-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
echo $form->errorSummary($model);
?>
<div class="col-md-6">
                  <?php

                echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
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
                              <?php

echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), [
                                'prompt' => ''
                            ])?>
                        <?php

if (User::isAdmin()) {
                            ?>      <?php

echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), [
                                'prompt' => ''
                            ])?>
      <?php

}
                        ?>
      </div>
	<div class="col-md-12 text-center">
      <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'award-event-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
   </div>
   <?php

TActiveForm::end();
?>
</div>