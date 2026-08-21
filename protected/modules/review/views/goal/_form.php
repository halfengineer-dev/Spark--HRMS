<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'goal-form',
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
<div class="col-md-6">
		 <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '','disabled' => 'disabled']) ?>
		 
		  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>

		 <?php echo $form->field($model, 'manager_id')->dropDownList($model->getManagerOptions(), ['prompt' => '']) ?>
 </div>
 <div class="col-md-6">
     <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
            
    <?php
       echo $form->field($model, 'start_date')->widget(yii\jui\DatePicker::class, [
                // 'dateFormat' => 'php:Y-m-d',
                'language' => 'en-US',
                'options' => [
                    'class' => 'form-control'
                ],
                'clientOptions' => [
                    'minDate' => date('Y-m-d', strtotime($model->isNewRecord ? '-2 months':'-13 months')),               
                    'maxDate' => date('Y-m-d', strtotime('+30 days')),
                    'changeMonth' => true,
                    'changeYear' => true
                ]
            ])?>
            	 	
 <?php echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class, [
                    // 'dateFormat' => 'php:Y-m-d',
                    'language' => 'en-US',
                    'options' => [
                        'class' => 'form-control'
                    ],
                    'clientOptions' => [
                        'minDate' => date('Y-m-d', strtotime($model->isNewRecord ? '-1 month':'-13 months')),
                        'maxDate' => date('Y-m-d', strtotime('+15 months')),
                        'changeMonth' => true,
                        'changeYear' => true
                    ]
                ])?>
                
                <?php if(User::isAdmin()){?>      <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>      
            </div>
       
 <div class="form-group col-md-12 text-end">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'goal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
