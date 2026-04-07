<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use borales\extensions\phoneInput\PhoneInput;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Vendor */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'id' => 'vendor-form',
    'options' => [
        'class' => 'row'
    ]
]);
?>
  <div class="col-md-12">
<?php
echo $form->errorSummary($model);
?>
</div>
	<div class="col-md-4">
                      <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
                      <?php echo $form->field($model, 'full_name')->textInput(['maxlength' => 255]) ?>
                      	<?php

                    echo $form->field($model, 'contact_no')
                        ->label(false)
                        ->input('contact_no', [
                        'placeholder' => 'Enter Phone Number',
                        'maxlength' => 10
                    ])
                        ->widget(PhoneInput::className(), [
                        'jsOptions' => [
                            'separateDialCode' => true,
                            'autoPlaceholder' => 'off',
                            'initialCountry' => 'IN'
                        ]
                    ]);
                    ?>
      
                     </div>
	<div class="col-md-4">
                      <?php echo $form->field($model, 'gst_number')->textInput(['maxlength' => 15])  ?>
                      <?php echo $form->field($model, 'bank_account')->textInput(['maxlength' => 32])  ?>
                      <?php echo $form->field($model, 'bank_ifsc')->textInput(['maxlength' => 16])  ?>
                      <?php if(User::isAdmin()){?>     
                      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
                      <?php }?>  
             </div>

	<div class="col-md-4">
      	               <?php echo $form->field($model, 'email')->textInput(['maxlength' => 255])  ?>
      	               <?php echo $form->field($model, 'bank_name')->textInput(['maxlength' => 32])  ?>
                       <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
      	</div>
	<div class="col-md-8">
      	                 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]); */ ?>
      	</div>
	<div class="col-md-12 text-end">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'vendor-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>