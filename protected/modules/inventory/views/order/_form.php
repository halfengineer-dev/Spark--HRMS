<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\Order */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
     <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'order-form',
          'options'=>[
            'class'=>'row'
        ]
    ]);
?>
<div class="col-md-12">
    <?php  echo $form->errorSummary($model); ?>
</div>
<div class="col-md-6">
    <?php echo $form->field($model, 'detail')->textInput(['maxlength' => 255]) ?>
 <?php echo $form->field($model, 'inventory_item_id')->dropDownList($model->getInventoryItemOptions(), ['prompt' => '']) ?>
            
<?php echo $form->field($model, 'vendor_id')->dropDownList($model->getVendorOptions(), ['prompt' => '']) ?>
<?php echo $form->field($model, 'quantity')->textInput() ?>
</div>
<div class="col-md-6">
    <?php

echo $form->field($model, 'expected_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => 0,
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
 <?php if(User::isAdmin()){?>  <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>  
</div>
<div class="form-group text-right col-md-12">
     <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'order-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>


 <?php TActiveForm::end(); ?>

</div>
