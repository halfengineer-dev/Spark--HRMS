<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Result */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
       // 'layout' => 'horizontal',
        'id' => 'result-form',
        'options'=>[
            'class'=>'row'
        ]
    ]);

    ?>
     <div class="col-md-6 offset-md-3">
         <?php echo $form->errorSummary($model);
    ?>
<?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>      
 <?php /*echo  $form->field($model, 'comment')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'comment')->textarea(['rows' => 6]); */ ?>
    <?php echo $form->field($model, 'image_file')->fileInput() ?>
    <?php echo $form->field($model, 'test_request_id')->dropDownList($model->getTestRequestOptions(), ['prompt' => '']) ?>
            
 <?php echo $form->field($model, 'test_case_id')->dropDownList($model->getTestCaseOptions(), ['prompt' => '']) ?>
            
         <div class="form-group text-center">
    <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'result-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
     </div>
    
<?php TActiveForm::end(); ?>

</div>
