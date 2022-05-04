<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Withdrawal */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'layout' => TActiveForm::LAYOUT_HORIZONTAL,
    'id' => 'withdrawal-form'
]);
?>
		<div class="row">
		<div class="col-md-6">
				<?php echo $form->field($model, 'amount')->textInput() ?>
                  <?php echo $form->field($model, 'currency_type_id')->dropDownList($model->getCurrencyTypeOptions(), ['prompt' => '']) ?>
                  <?php echo $form->field($model, 'transaction')->textInput(['maxlength' => 255])  ?>
                  <?php echo  $form->field($model, 'detail')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'detail')->textarea(['rows' => 6]); */ ?>
			</div>
		<div class="col-md-6">
	               <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => '']) ?>
            	  <?php

            echo $form->field($model, 'converted_on')->widget(yii\jui\DatePicker::class, [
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
              <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
            <?php if(User::isAdmin()){?>   
                       <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
              <?php }?>  
		</div>
	</div>
	<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'withdrawal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>