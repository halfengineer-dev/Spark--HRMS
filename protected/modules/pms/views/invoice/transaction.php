<?php
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;
use app\base\BasePageHeader;

/* @var $this yii\web\View */

/* $this->title = Yii::t('app', 'Add'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Invoice'),
    'url' => [
        '#'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Transaction Number');

?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	<div class="panel">
		<header class="panel-heading">
                 <?php echo strtoupper('Add Transaction Number'); ?>
               </header>

		<div class="panel-body">
<?php
$form = TActiveForm::begin([
    'id' => 'invoice-form',
    'layout' => 'horizontal',
    'enableClientValidation' => false
]);
?>
	
			 <?php echo $form->field($model, 'transaction')->textInput(['maxlength' => 255]) ?>
			 	  <?php

    echo $form->field($model, 'paid_on')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'minDate' => date('Y-m-d'),
            'changeMonth' => true,
            'changeYear' => true,
            'disabled' => true
        ]
    ])?>

			<div class="form-group clearfix">
				<div class="col-md-12 text-right">
    <?= Html::submitButton(Yii::t('app', 'Save') , ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
    </div>
			</div>
<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>