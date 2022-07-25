<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Review'),
    'url' => [
        '/elearning'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goal'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Select');
?>
<div class="wrapper">
	<div class="card">
		<div class="interview-update">
	<?=  \app\components\PageHeader::widget(); ?>
	</div>
	</div>


	<div class="content-section clearfix card">
		<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'review-form',
        'options' => [
            'class' => 'row justify-content-center'
        ]
    ]);
    ?>
    <div class="col-md-3">
        <?php echo $form->field($model, 'avg_percent')->textInput()->label('Enter Value'); ?>
			</div>
			<div class="form-group">
			<?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions()) ?>
			</div>
			<div class="form-group text-center mt-4 ml-4">
         <?= Html::submitButton(Yii::t('app', 'Review') , ['id'=> 'review-form-submit','class' =>'btn btn-success']) ?>
    </div>
			
    <?php TActiveForm::end(); ?>

</div>
	</div>
	<div>
	<?php

echo $this->render('package-review', [
    'goal' => $goal,
    'package' => $package,
    'revised' => $revised
]);
?>
	</div>
</div>