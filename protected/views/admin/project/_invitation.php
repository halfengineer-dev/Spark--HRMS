<?php
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $project,
    'url' => $project->getUrl()
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-heading">
	  <?= \app\components\PageHeader::widget(['model'=> $project , 'showActions' => false]); ?>
   </div>
		<div class="panel-body">
		<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Invitation */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="panel-heading">
<?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
</header>


<?php if (Yii::$app->session->hasFlash('invite')): ?>
<div class="alert alert-info">
    <?php echo Yii::$app->session->getFlash('invite')?>
</div>
<?php endif; ?>
<div class="panel-body">
    <?php
    $form = TActiveForm::begin([
        'id' => 'invitation-form'
    ]);
    ?>
<div class="col-md-4">
<?= $form->field($model, 'role_id')->dropDownList($model->getRoleOptions(), ['prompt' => '']) ?>
</div>
	<div class="col-md-4">
<?= $form->field($model, 'email')->textInput(['maxlength' => 256]) ?>
</div>
	<div class="col-md-12">
	<?php echo  $form->field($model, 'message')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'full' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?> 		
</div>
	<div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
		<?= Html::a('Skip' , ['/project/view/'.$project->id ],['class' =>  'btn btn-default']);?>
    	<?= Html::submitButton((Yii::$app->controller->action->id == 'invitation')? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'invitation-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
   		<?= Html::submitButton(Yii::t('app', 'Save More'), ['id'=> 'invitation-form-submit2','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary',  'name' => 'save-page', 'value' => 'more']) ?>
        </div>
	</div>
    <?php TActiveForm::end(); ?>
</div>

	</div>
	</div>
</div>


