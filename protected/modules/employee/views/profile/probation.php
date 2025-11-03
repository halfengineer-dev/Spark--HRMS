<?php

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Profile */
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\jui\DatePicker;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Profiles'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $model->id,
    'url' => [
        'view',
        'id' => $model->id
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Probation');
?>
<div class="wrapper">
	<div class="card">
		<div class="profile-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix card">
		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'profile-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
  <div class="col-md-12">
  	<?php
echo $form->errorSummary($model);
?>
  </div>

			<div class="col-md-6">
 <?php

echo $form->field($model, 'probation_completed')->widget(DatePicker::class, [
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        // 'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
])?>
<div class="form-group col-md-12 text-end">
	 <?= Html::submitButton(Yii::t('app', 'Update'), ['id'=> 'profile-form-submit','class' => 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
		</div>

	</div>