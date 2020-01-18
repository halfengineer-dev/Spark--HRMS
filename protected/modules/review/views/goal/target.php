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
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['target', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Target');

?>

<div class="wrapper">
	<div class="card">
    <div class="goal-create">
    	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
    </div>
  </div>

	<div class="content-section clearfix card">
		<header class="card-header">
       <?php echo strtoupper(Yii::$app->controller->action->id); ?>
    </header>
		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'goal-form',
        'options'=>[
          'class'=>'row'
        ]
    ]);
    ?>
    <div class="col-md-12">
        <?php
    echo $form->errorSummary($model);
    ?>
    </div>
  
    <div class="col-md-6">
     <?php echo   $form->field($model, 'primary_targets')->textarea(['rows' => 6]); ?>
	 		<?php echo  $form->field($model, 'secondary_targets')->textarea(['rows' => 6]); ?>
	 		</div>
     <div class="col-md-6">
     	<?php echo  $form->field($model, 'other_targets')->textarea(['rows' => 6]); ?>
     </div>
			<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Add') : Yii::t('app', 'Update'), ['id'=> 'goal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 				</div>

<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>


