<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use borales\extensions\phoneInput\PhoneInput;
use kartik\rating\StarRating;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Client */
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
    'layout' => TActiveForm::LAYOUT_HORIZONTAL,
    'id' => 'client-form',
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
	<div class="col-md-6">
          <?php

        echo $form->field($model, 'name')->textInput([
            'maxlength' => 255
        ])?>
          <?php

        echo $form->field($model, 'email')->textInput([
            'maxlength' => 255
        ])?>
          <?php
        echo $form->field($model, 'phone')->widget(PhoneInput::className(), [
            'jsOptions' => [
                'separateDialCode' => true,
                'autoPlaceholder' => 'off',
                'nationalMode' => false
            ]
        ]);
        ?>
          <?php

        echo $form->field($model, 'skype_id')->textInput([
            'maxlength' => 128
        ])?>
          <?php

        echo $form->field($model, 'alternate_email')->textInput([
            'maxlength' => 255
        ])?>
          <?php

        if (User::isAdmin()) {
            ?>	 <?php

            echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions())?>
              <?php
        }
        ?>
        <?php
        echo $form->field($model, 'rating_id')->widget(StarRating::class, [
            'pluginOptions' => [
                'size' => 'sm',
                'stars' => 5,
                'min' => 0,
                'max' => 5,
                'step' => 1,
                'starCaptions' => $model->getRatingOptions()
            ]
        ]);
        ?>
</div>
	<div class="col-md-6">
	          <?php

        echo $form->field($model, 'company_name')->textInput([
            'maxlength' => 512
        ])?>
              <?php

            echo $form->field($model, 'address')->textInput([
                'maxlength' => 128
            ])?>
              <?php

            echo $form->field($model, 'country')->dropDownList($model->getCountryOptions(), [
                'prompt' => ''
            ])?>
              <?php

            echo $form->field($model, 'registration_no')->textInput([
                'maxlength' => 255
            ])?>
              <?php

            echo $form->field($model, 'tax_no')->textInput([
                'maxlength' => 255
            ])?>
              <?php
            // echo $form->field($model, 'total_paid')->textInput(['maxlength' => 32]) ?>
              <?php

            echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions())?>
	</div>

	<div class="form-group col-md-12 text-right">
         <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'client-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
     </div>
<?php

TActiveForm::end();
?>
</div>

