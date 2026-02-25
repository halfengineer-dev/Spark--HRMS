<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use app\models\User;
use yii\helpers\Html;
use yii\jui\DatePicker;
/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Request */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    // 'layout' => TActiveForm::LAYOUT_INLINE,
    'id' => 'request-form',
    'options' => [
        'class' => 'row'
    ]
]);
echo $form->errorSummary($model);
?>
         <div class="col-md-6">
                  <?php echo $form->field($model, 'name')->textInput(['maxlength' => 256]) ?>
                             
                               <div class="row">
			<div class="col-md-6">
			 <?php echo $form->field($model, 'destination')->textInput(['maxlength' => 255]) ?>
			</div>
			<div class="col-md-6">
				  <?php echo $form->field($model, 'mode')->dropDownList($model->getModeOptions(), ['prompt' => '']) ?>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
			<?php

echo $form->field($model, 'travel_date')->widget(DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        //'minDate' => \date('Y-m-d'),
        'maxDate' => \date('Y-m-d', strtotime('+30 days')),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
			</div>
			<div class="col-md-6">
			 <?php

    echo $form->field($model, 'return_date')->widget(DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            //'minDate' => \date('Y-m-d'),
            'maxDate' => \date('Y-m-d', strtotime('+30 days')),
            'changeMonth' => true,
            'changeYear' => true
        ]
    ])?>
			</div>
		</div>


		<div class="row">
			<div class="col-md-6">
                                <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
                              </div>
			<div class="col-md-6">
                                 <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>        
                                 </div>

		</div>

	</div>
	<div class="col-md-6">
                              <?php echo  $form->field($model, 'purpose')->widget (TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); ?>
                                      
               </div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'request-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>