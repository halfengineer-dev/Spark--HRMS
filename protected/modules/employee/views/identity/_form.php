<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use borales\extensions\phoneInput\PhoneInput;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Identity */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
     <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'identity-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    ?>
<div class="col-md-12">
	<?=$form->errorSummary($model);?>

</div>

	<div class="col-md-6">
             <?= $form->field($model, 'adhaar_number')->textInput(['maxlength' => 255]) ?>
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
            <?= $form->field($model, 'pan_number')->textInput(['maxlength' => 256])  ?>
</div>
	<div class="col-md-6">
			 <?= $form->field($model, 'passport_no')->textInput(['maxlength' => 255])  ?>
             <?= $form->field($model, 'epf_number')->textInput(['maxlength' => 256])  ?>
             <?= $form->field($model, 'esi_number')->textInput(['maxlength' => 256])  ?>
             <?php if(User::isAdmin()){?>	
           		 <?= $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
           	 <?php }?>		
</div>
	<div class="form-group col-md-12 text-end">
		 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'identity-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
 <?php TActiveForm::end(); ?>

</div>
