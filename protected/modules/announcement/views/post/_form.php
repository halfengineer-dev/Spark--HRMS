<?php
use app\components\TActiveForm;
use app\models\Department;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\announcement\models\Post */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'post-form',
        'options'=>[
          'class'=>'row'
           ]
    ]);
?>
<div class="col-md-12">
    <?php
    echo $form->errorSummary($model);
    ?>
</div>

<div class="col-md-9">
    <?php echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
    <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
</div>
<div class="col-md-3">  
    <?php echo $form->field($model, 'company_id')->dropDownList($model->getCompanyOptions(), ['prompt' => ''])  ?>
	<?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => ''])  ?>
	 		
    <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		

    <?php

        echo $form->field($model, 'end_time')->widget(yii\jui\DatePicker::class, [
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
	 		
    <?php echo $form->field($model, 'is_sticky')->checkbox()//$form->field($model, 'is_sticky')->widget(kartik\widgets\SwitchInput::class,[]) ?>
	 <?php echo $form->field($department, 'department_id')->checkboxList(ArrayHelper::map(Department::find()->all(), 'id', 'title')) ?>	
</div>
<div class="form-group col-md-12 text-right">
	
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'post-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 </div>

    <?php TActiveForm::end(); ?>


</div>
