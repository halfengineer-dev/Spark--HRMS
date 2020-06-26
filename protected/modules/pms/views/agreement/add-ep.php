<?php

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */

/* $this->title = Yii::t('app', 'Add'); */
use app\components\TActiveForm;
use yii\bootstrap4\Html;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Agreements'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="agreement-create">
			<?=  \app\components\PageHeader::widget(["model"=>$model->project]); ?>
		</div>

	</div>

	<div class="content-section clearfix card">

<header class="card-header">
  <?php echo strtoupper(Yii::$app->controller->action->id); ?>
 </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
     'id' => 'agreement-form',
         'options'=>[
             'class'=>'row'
         ]
    ]);
    ?>
<div class="col-md-12">
<?php  echo $form->errorSummary($model);
    ?>
</div>
<div class="col-md-6">
	<?php echo $form->field($model, 'is_scope')->checkbox(['checked' => 'true'])->label("Enable Scope")?>
	 	

		 <?php echo $form->field($model, 'is_payment')->checkbox(['checked' => 'true'])->label("Enable Milestones") ?>
	 	
		 <?php echo $form->field($model, 'is_deliverable')->checkbox(['checked' => 'true'])->label("Enable Deliverable") ?>
</div>
<div class="form-group col-md-12 text-right">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Next') : Yii::t('app', 'Update'), ['id'=> 'agreement-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

    <?php TActiveForm::end(); ?>

</div>
		</div>
</div>


