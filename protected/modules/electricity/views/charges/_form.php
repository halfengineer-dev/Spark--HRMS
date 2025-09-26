<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Charges */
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

    'id' => 'charges-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
             <div class="col-md-4">     <?php

            echo $form->field($model, 'unit_rate')->textInput([
                'maxlength' => 3
            ])?>
                </div>
	<div class="col-md-4">
                              <?php

                            echo $form->field($model, 'valid_from')->widget(yii\jui\DatePicker::class, [
                                // 'dateFormat' => 'php:Y-m-d',
                                'options' => [
                                    'class' => 'form-control'
                                ],
                                'clientOptions' => [
                                    'minDate' => \date('Y-m-d'),
                                    'maxDate' => \date('Y-m-d', strtotime('+30 days')),
                                    'changeMonth' => true,
                                    'changeYear' => true
                                ]
                            ])?>
                                            </div>
                              <?php
                            /*
                             * echo $form->field($model, 'valid_to')->widget(yii\jui\DatePicker::class,
                             * [
                             * //'dateFormat' => 'php:Y-m-d',
                             * 'options' => [ 'class' => 'form-control' ],
                             * 'clientOptions' =>
                             * [
                             * 'minDate' => \date('Y-m-d'),
                             * 'maxDate' => \date('Y-m-d',strtotime('+30 days')),
                             * 'changeMonth' => true,'changeYear' => true ] ])
                             */
                            ?>
      <div class="col-md-4">
                        <?php

                        if (User::isAdmin()) {
                            ?>      <?php

                            echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), [
                                'prompt' => ''
                            ])?>
                            </div>
      <?php
                        }
                        ?>        <div class="col-md-6">                 <?php

                        // echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), [
                        // 'prompt' => ''
                        // ]) ?>
                        </div>

                                <?php
                                echo $form->field($model, 'description')->widget(app\components\TRichTextEditor::className(), [
                                    'options' => [
                                        'rows' => 6
                                    ],
                                    'preset' => 'basic'
                                ]);
                                $form->field($model, 'description')->textarea([
                                    'rows' => 6
                                ]);
                                ?>

                  <div class="col-md-12 text-end">
      <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'charges-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
   </div>
   <?php

TActiveForm::end();
?>
</div>