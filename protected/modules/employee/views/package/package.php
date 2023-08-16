<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Package */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Recruitment'),
    'url' => [
        '/recruitment'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Packages'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="package-create">
			<?=  \app\components\PageHeader::widget(['model' => $model->ctc]); ?>
		</div>
	</div>
	<div class="content-section card">
		<div class="card-body">
   <?php

$form = TActiveForm::begin([
    'id' => 'package-form',
    'options' => [
        'class' => 'row justify-content-center'
    ]
]);
// echo $form->errorSummary($model);
?>
        <div class="col-lg-6">
             <?php echo $form->field($model, 'gross')->textInput()->label('Gross Amount' . ' [Monthly] ') ?>
             <?=$form->field($model, 'stipend')->checkbox();?>
             <?php if(isset($model->night_shift_allowance)){?>
	     	<?php echo $form->field($model, 'night_shift_allowance')->checkbox()  ?>
	     	<?php }?>
             <div class="text-center">
           <?= Html::submitButton(Yii::t('app', 'Submit') , ['id'=> 'package-form','class' =>'btn btn-success']) ?>
           </div>
			</div>
	
   <?php TActiveForm::end(); ?>
</div>
	</div>
</div>

