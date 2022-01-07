<?php
use app\components\TActiveForm;
use app\modules\meal\models\Feedback;
use yii\helpers\Html;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meals'),
    'url' => [
        '/meal'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feedbacks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="feedback-create">
			<?=  \app\components\PageHeader::widget(); ?>
		</div>
	</div>

	<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
	<div class="card wrapper mt-2 quiz-wrapper">

    <?php
    $form = TActiveForm::begin([
        'id' => 'quiz-form',
        'options' => [
            'class' => 'row justify-content-center'
        ]
    ]);
    ?>
	<div class="col-lg-6">
                  <?php echo $form->field($model, 'record_id')->dropDownList(Feedback::getRecordOptions())->label('Record') ?>
		<div class="text-center">
		 <?= Html::submitButton(Yii::t('app', 'Next') , ['id'=> 'quiz-form-submit','class' => 'btn btn-success p-2 px-4']) ?>
    </div>
		</div>
	
	 <?php TActiveForm::end(); ?>

		</div>
</div>