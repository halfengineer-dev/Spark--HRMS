<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\models\UserRole */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
       // 'layout' => 'horizontal',
        'id' => 'user-role-form',
        'options'=>[
            'class'=>'row'
        ]
    ]);
    
    //echo $form->errorSummary($model);
    ?>

<div class="col-md-6 offset-md-3">
    <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
    <?php echo $form->field($model, 'rank_id')->textInput(['maxlength' => 255]) ?>
   <?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
     <?php }?>
     <div class="form-group text-center">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'user-role-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    
</div>

 <?php TActiveForm::end(); ?>

</div>
