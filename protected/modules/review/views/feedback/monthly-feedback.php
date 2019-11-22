<?php
use app\components\TActiveForm;
use app\modules\review\models\Goal;
use kartik\select2\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feedback'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>
<div class="wrapper">
	<div class="panel">
		<div class="goal-create">
        	<?=  \app\components\PageHeader::widget(['title'=>'Add Feedback']); ?>
        </div>

	</div>

	<div class="content-section clearfix panel">

		<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'monthly-feedback-form'
    ]);

    echo $form->errorSummary($model);
    ?>

<div class="col-md-8">

	 <?php

echo $form->field($model, 'month_year')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control',
        'autoclose' => true,
        'minViewMode' => 'months'
    ]
])?>

<?php

echo $form->field($model, 'goal_id')->widget(Select2::classname(), [
    'data' => Goal::getGoalUsers(),
    'options' => [
        'placeholder' => 'Select a User ...',
        'multiple' => true
    ],
    'pluginOptions' => [
        'allowClear' => true
    ]
]);

?>

	</div>

			<div class="form-group">
         	<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Add') : Yii::t('app', 'Update'), ['id'=> 'monthly-feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

</div>

	</div>
</div>