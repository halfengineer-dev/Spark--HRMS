<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Reading */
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

    'id' => 'reading-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?><div class="col-md-4">
                  <?php

                echo $form->field($model, 'value')->textInput([
                    'maxlength' => 10
                ])?>
                </div>
                <div class="col-md-4">
                              <?php

                            echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
                                // 'dateFormat' => 'php:Y-m-d',
                                'options' => [
                                    'class' => 'form-control'
                                ],
                                'clientOptions' => [
                                    'minDate' => \date('Y-m-d'),
                                    'maxDate' => \date('Y-m-d'),
                                    'changeMonth' => true,
                                    'changeYear' => true
                                ]
                            ])?>
                            </div>
                            			<div class="col-md-4">
                              <?php
                            echo $form->field($model, 'time')->widget(TimePicker::class, [
                                'options' => [
                                    'placeholder' => 'Enter time'
                                ],
                                'pluginOptions' => [
                                    'format' => 'HH:ii',
                                    // 'minuteStep' => 1,
                                    'autoclose' => true,
                                    'showMeridian' => false
                                ]
                            ]);
                            ?>
                            </div>

                              <?php

                            // echo $form->field($model, 'meter_id')->dropDownList($model->getMeterOptions(), [
                            // 'prompt' => ''
                            // ]) ?>
                              <?php
                            /* echo $form->field($model, 'remark')->textInput(['maxlength' => 128]) */
                            ?>

                            <div class="col-md-4">
                        <?php

                        if (User::isAdmin()) {
                            ?>      <?php

                            echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), [
                                'prompt' => ''
                            ])?>
      <?php
                        }
                        ?>
                        </div>                    <?php
                        /* echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) */
                        ?>
                  <div class="col-md-12 text-end">
      <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'reading-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
   </div>
   <?php

TActiveForm::end();
?>
</div>