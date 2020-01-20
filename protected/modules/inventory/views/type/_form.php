<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\Type */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        //'layout' => 'horizontal',
        'id' => 'type-form',
         'options'=>[
            'class'=>'row'
        ]
    ]);
?>
<div class="col-md-6 offset-md-3">
    <?php
    echo $form->errorSummary($model);
    ?>
  <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
<?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?>      
 <div class="form-group text-center">
    <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'type-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
  </div>
</div>

<?php TActiveForm::end(); ?>

</div>
