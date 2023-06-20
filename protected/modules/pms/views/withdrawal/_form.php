<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Withdrawal */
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
    'id' => 'withdrawal-form',
    'options' => [
        'class' => 'row'
    ]
]);
?>
		<div class="col-md-9">
		<div class="row">
			<div class="col-md-6">
		<?php

echo $form->field($model, 'amount')->textInput()?>
		</div>

			<div class="col-md-6">
		 <?php

echo $form->field($model, 'currency_type_id')->dropDownList($model->getCurrencyTypeOptions(), [
    'prompt' => ''
])?>
		</div>
		</div>
		<div class="row">
			<div class="col-md-6">
		<?php

echo $form->field($model, 'payment_link')->textInput()?>
		</div>

			<div class="col-md-6">
  <?php

echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), [
    'prompt' => '---SELECT---'
])?>
		</div>


		</div>
			 <?php

    echo $form->field($model, 'detail')->widget(app\components\TRichTextEditor::className(), [
        'options' => [
            'rows' => 6
        ],
        'preset' => 'basic'
    ]);
    ?>

</div>
	<div class="col-md-3">


                  <?php

                echo $form->field($model, 'transaction')->textInput([
                    'maxlength' => 255
                ])?>

 <?php

if (User::isAdmin()) {
    ?>
                       <?php

    echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), [
        'prompt' => '---SELECT---'
    ])?>
              <?php
}
?>
	               <?php

                echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), [
                    'prompt' => '---SELECT---'
                ])?>
                
                   <?php

                echo $form->field($model, 'invoice_id')->dropDownList($model->getInvoiceOptions(), [
                    'prompt' => '---SELECT---'
                ])?>
                
		</div>
	<div class="col-md-12 text-right">
      <?=Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id' => 'withdrawal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
   </div>
<?php

TActiveForm::end();
?>
</div>