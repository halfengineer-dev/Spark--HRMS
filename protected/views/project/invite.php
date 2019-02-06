<?php
use app\components\TActiveForm;
use app\models\Invitation;
use app\models\User;
use yii\helpers\Html;
use app\models\ProjectRole;

/* @var $this yii\web\View */
/* @var $model app\models\Project */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="project-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>
	
<?php
/* $this->context->startPanel();
//$this->context->addPanelView('Team', $model, '');
$this->context->addPanelView('Send Invitation', $model, 'invite');
$this->context->endPanel(); */
?>

	<div class="content-section clearfix panel">

		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'project-form'
    ]);
    ?>
<div class="col-md-9">

	<?php echo $form->field($model, 'project_id')->dropDownList(Invitation::getProjectOptions(), ['prompt' => ''])  ?>

	 <?php echo $form->field($model, 'role')->dropDownList(Invitation::getProjectRoleOptions(), ['prompt' => '']) ?>
	 <?php echo $form->field($model, 'email_id')->textInput(['maxlength' => 255]) ?>
	 		
<?php echo  $form->field($model, 'message')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] );?>
	</div>
			<div class="col-md-3"></div>
			<div class="form-group">
				<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'task-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    
    </div>
			</div>

    <?php TActiveForm::end(); ?>

</div>
	</div>
</div>