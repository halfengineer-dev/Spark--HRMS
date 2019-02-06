<?php
use app\components\TActiveForm;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\models\ProjectPlatform */

/* $this->title = Yii::t('app', 'Add'); */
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
			<header class="panel-heading">
                            <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
                        </header>
			<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'project-platform-form'
    
    ]);
    ?>
<?php echo $form->field($model, 'type_id')->dropDownList($model->getPlatformOptions(), ['prompt' => '']) ?>
<?php echo $form->field($model, 'repo_url')->textInput(['maxlength' => 256]) ?>	
<?php //echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
	   <div class="form-group">
					<div
						class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
			
		<?= Html::a('Skip' , ['/project/milestones/'.$model->project_id ],['class' =>  'btn btn-default']);?>
    
    
    <?= Html::submitButton((Yii::$app->controller->action->id == 'platform')? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-platform-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
   		<?= Html::submitButton(Yii::t('app', 'Save More'), ['id'=> 'project-platform-form-submit2','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary',  'name' => 'save-page', 'value' => 'more']) ?>
    </div>
				</div>
    <?php TActiveForm::end(); ?>
</div>
		</div>
	</div>
</div>