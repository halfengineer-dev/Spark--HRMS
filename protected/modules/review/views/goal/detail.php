<?php
use app\components\TActiveForm;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goals'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="goal-create panel-body">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">
		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'goal-form'
    ]);
    
    echo $form->errorSummary($model);
    ?>
    <div class="col-md-6 col-md-offset-3">
    <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['prompt' => '--- SELECT ---']) ?>
    <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '--- SELECT ---']) ?>
    	
    </div>
			<div class="form-group">
				<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
  <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Next') : Yii::t('app', 'Add'), ['id'=> 'goal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 				</div>
			</div>
<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>


