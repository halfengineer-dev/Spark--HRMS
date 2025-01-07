<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ReleaseSheetItem */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    //
    'id' => 'release-sheet-item-form'
]);
echo $form->errorSummary($model);
?>
<div class="row">

		<div class="col-md-6">
               
            <?php if(User::isAdmin()){?>     
             <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>      
                              <?php

                            echo $form->field($model, 'release_date')->widget(yii\jui\DatePicker::class, [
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
                            echo $form->field($model, 'release_time')->widget(TimePicker::class, [
                                'options' => [
                                    'class' => 'form-control'
                                ],
                                'pluginOptions' => [
                                    'format' => 'HH:ii',
                                    'autoclose' => true,
                                    'showMeridian' => false,
                                    'defaultTime' => '00:00'
                                ]
                            ]);
                            ?> 
                              <?php
                            if (User::hasRankGreaterThan(9000)) {
                                echo $form->field($model, 'client_date')->widget(yii\jui\DatePicker::class, [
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
                                ]);
                            }
                            ?>
                                                          
                              <?php echo $form->field($model, 'milestone_id')->dropDownList($model->getMilestoneOptions(), ['prompt' => '']) ?>
                              <?php echo $form->field($model, 'platform_id')->dropDownList($model->getPlatformOptions(), ['prompt' => ''])  ?>
                              <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
               </div>
		<div class="col-md-6">
		  <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?>
   <?php echo  $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comment')->textarea(['rows' => 6]); ?>
                      
                              <?php //echo $form->field($model, 'project_id')->dropDownList($model->getProjectOptions(), ['prompt' => '']) ?>
                     </div>
	</div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'release-sheet-item-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>