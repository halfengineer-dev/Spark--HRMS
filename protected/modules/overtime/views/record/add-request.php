<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\overtime\models\Employee */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Overtimes'),
    'url' => [
        '/overtime'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="employee-create">
			<?=  \app\components\PageHeader::widget(['title' => 'Employee']); ?>
		</div>
	</div>

	<div class="content-section clearfix card">

		<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
		<div class="card-body">
   <?php

$form = TActiveForm::begin([

    'id' => 'employee-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
// echo $form->errorSummary($model);
?>
<div class="col-md-6">
<?php echo $form->field($model, 'record_id')->dropDownList($model->getRecordOptions(),['disabled' => true]) ?>
                              <?php echo $form->field($model, 'user_id')->dropDownList($model->getUserOptions(), ['disabled' => true]) ?>
                             <?php echo $form->field($model, 'duration_type')->dropDownList($model->getDurationTypeOptions()) ?>      
                            
</div>

			<div class="col-md-12 text-right">
      <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'employee-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
   </div>
   <?php TActiveForm::end(); ?>
</div>
	</div>
</div>
