<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use app\modules\finance\models\ChequeTemplate;
use app\modules\finance\models\Cheque;

/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\ChequeTemplate */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'cheque-template-form'
    ]);

    echo $form->errorSummary($model);
    ?>
<div class="col-md-12">
		<div class="row">
			<div class="col-md-9">
    <?php echo $form->field($model, 'title')->textInput(['maxlength' => 255]) ?>
    <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); */ ?>
    </div>
			<div class="col-md-3">
     <?php //echo $form->field($model, 'content_file')->fileInput()  ?>
     <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
     <?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>	
    </div>


			<div class="col-md-4">
				<p class="help-block" align="left">Allowed templete keys are:</p>
				<ul>
		<?php
		foreach (Cheque::getKeys() as $key => $value) {
		    echo "<li> {{$key}} => $value ";
		}
       ?>
</ul>
			</div>


			<div class="form-group">
				<div
					class="col-md-12 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'cheque-template-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

</div>

	</div>
</div>