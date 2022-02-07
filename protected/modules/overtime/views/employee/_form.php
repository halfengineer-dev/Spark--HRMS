<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\overtime\models\Employee */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'employee-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
// echo $form->errorSummary($model);
?>
<div class="col-md-6">
<?php echo $form->field($model, 'record_id')->dropDownList($model->getRecordOptions(),['disabled' => true]) ?>
                              <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['disabled' => true]) ?>
                             <?php echo $form->field($model, 'duration_type')->dropDownList($model->getDurationTypeOptions()) ?>      
                              <?php

if (User::hasRankGreaterThan(10000)) {
                                echo $form->field($model, 'is_payable')->checkbox();
                            }
                            ?>
                              <?php

                            $form->field($model, 'in_time')->widget(yii\jui\DatePicker::class, [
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

                            $form->field($model, 'out_time')->widget(yii\jui\DatePicker::class, [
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
                 <?php if(User::isAdmin()){?>      
                 	<?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     			<?php }?>                       
</div>

	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'employee-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>