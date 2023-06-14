<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\AccessCard */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'access-card-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
<div class="col-md-12">   <?php
echo $form->errorSummary($model);
?></div>
	<div class="col-md-6">
     <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '','disabled'=>'true']) ?>
     <?php echo $form->field($model, 'card_id')->textInput(['maxlength' => 256]) ?>
     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
       <?php if(User::isAdmin()){?>   
</div>
	<div class="col-md-6">
		<div class="row">
			<div class="col-md-6"> <?php

        echo $form->field($model, 'issue_date')->widget(yii\jui\DatePicker::class, [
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
    
        </div>
			<div class="col-md-6">
             <?php

        echo $form->field($model, 'valid_till')->widget(yii\jui\DatePicker::class, [
            // 'dateFormat' => 'php:Y-m-d',
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'minDate' => date('Y-m-d'),
                'maxDate' => date('Y-m-d', strtotime('+1 year')),
                'changeMonth' => true,
                'changeYear' => true
            ]
        ])?>
         </div>
		</div>
     
     <?php }?>
<?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>
</div>
	<div class="form-group text-right col-md-12">
     <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'access-card-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

 <?php TActiveForm::end(); ?>

</div>
