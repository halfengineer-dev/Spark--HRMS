<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\announcement\models\PostUser */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
       // 'layout' => 'horizontal',
        'id' => 'post-user-form',
        'options'=>[
          'class'=>'row'
           ]
    ]);
?>

 <div class="col-md-6 offset-md-3">
 	<?php
 echo $form->errorSummary($model);
    ?>
 	<?php echo $form->field($model, 'announcement_id')->dropDownList($model->getAnnouncementOptions(), ['prompt' => '']) ?>
	 		
<?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '']) ?>
 <?php echo $form->field($model, 'department_id')->dropDownList($model->getDepartmentOptions(), ['prompt' => '']) ?>
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	 <?php }?>		
 <?php //echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
	 		
 <div class="form-group text-center">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'post-user-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>
 </div>
 <?php TActiveForm::end(); ?>

</div>
