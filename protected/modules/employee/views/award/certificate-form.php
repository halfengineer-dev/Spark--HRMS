<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use app\modules\employee\models\Award;

/* @var $this yii\web\View */

$this->params['breadcrumbs'][] = [
    'label' => $model,
    'url' => [
        'view',
        'id' => $model->id
    ]
];

$this->params['breadcrumbs'][] = Yii::t('app', 'Send');
?>
<div class="wrapper">
	<div class="card">
		<div class="interview-update">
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
        'id' => 'certificate-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-6 offset-md-3">
        <?php echo $form->field($form_model, 'employee')->textInput(['disabled' => true]) ?>
        <?php echo $form->field($form_model, 'type')->dropDownList(Award::getTypeOptions()) ?>
        <?php

        echo $form->field($form_model, 'date')->widget(yii\jui\DatePicker::class, [
            'options' => [
                'class' => 'form-control'
            ],
            'clientOptions' => [
                'maxDate' => date('Y-m-d'),
                'changeMonth' => true,
                'changeYear' => true
            ]
        ])?>
                 <?php echo $form->field($form_model, 'period')->textInput() ?>
 <div class="form-group text-center">
         <?= Html::submitButton(Yii::t('app', 'Submit') , ['id'=> 'certificate-form-submit', 'class' => 'btn btn-success' ]) ?>
    </div>
			</div>
 
		

    <?php TActiveForm::end(); ?>

</div>
	</div>
</div>