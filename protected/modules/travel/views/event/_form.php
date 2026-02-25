<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\datetime\DateTimePicker;
use yii\helpers\Html;
use app\modules\travel\models\Request;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Event */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_INLINE,
    'id' => 'event-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
		<div class="row">
			<div class="col-md-6">
                             
                  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
                              </div>
			<div class="col-md-6">
                                <?php echo $form->field($model, 'confirmation_no')->textInput(['maxlength' => 128])  ?>
                                 </div>

		</div>

		<div class="row">
			<div class="col-md-6">
                                <?php

                                echo $form->field($model, 'start_time')->widget(DateTimePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Select date & time...'
                                    ],
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'yyyy-mm-dd hh:ii:ss',
                                        // 'startDate' => date('Y-m-d'),
                                        'endDate' => date('Y-m-d', strtotime('+30 days')),
                                        'todayHighlight' => true
                                    ]
                                ]);
                                ?>
                              </div>
			<div class="col-md-6">
                                <?php
                                echo $form->field($model, 'end_time')->widget(DateTimePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Select date & time...'
                                    ],
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'yyyy-mm-dd hh:ii:ss',
                                        // / 'startDate' => date('Y-m-d'),
                                        'endDate' => date('Y-m-d', strtotime('+30 days')),
                                        'todayHighlight' => true
                                    ]
                                ]);
                                ?>
                                 </div>

		</div>


		<div class="row">
			<div class="col-md-4">
                              <?php echo $form->field($model, 'currency_id')->dropDownList($model->getCurrencyOptions(), ['prompt' => ''])  ?>
                         
                                 </div>
			<div class="col-md-4">
                               
                    <?php echo $form->field($model, 'charges')->textInput(['maxlength' => 10]) ?>
                              </div>
			<div class="col-md-4">
                               <?php echo $form->field($model, 'extra_charges')->textInput(['maxlength' => 10])  ?>
                                 </div>

		</div>  
                              
                            
                              <?php /*echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'conclusion')->textarea(['rows' => 6]); */ ?>
                         	<div class="row">
			<div class="col-md-6">
               
                              <?php echo $form->field($model, 'file')->fileInput()  ?>
                              </div>
			<div class="col-md-6">
	<?php if (!Yii::$app->request->get('route_id')) { ?>
			  <?php
    echo $form->field($model, 'route_id')->dropDownList(Request::getRouteOptions($model->request_id), [
        'prompt' => 'Select Route'
    ])?>
  <?php }?> 
                          </div>

		</div>
	</div>

	<div class="col-md-6">


		<div class="row">
			<div class="col-md-6">
               
                                <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                              </div>
			<div class="col-md-6">
                           <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>            </div>

		</div>
                   <?php echo  $form->field($model, 'purpose')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); ?>
                            
                                   
               </div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'event-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>