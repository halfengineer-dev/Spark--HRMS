<?php
use app\components\TActiveForm;
use kartik\range\RangeInput;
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

$this->params['breadcrumbs'][] = Yii::t('app', 'Final Review');

?>

<div class="wrapper">
	<div class="panel">

		<div class="goal-create">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
</div>

	</div>

	<div class="content-section clearfix panel">
		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'goal-form'
    ]);
    
    echo $form->errorSummary($model);
    ?>
    <div class="col-md-8">
      <?php
    echo $form->field($model,'final_rating')->widget(RangeInput::classname(), [
        'options' => [
            'placeholder' => '(0 - 10)'
        ],
        'html5Container' => [
            'style' => '90%'
        ],
        'html5Options' => [
            'min' => 0,
            'max' => 10
        ]
    
    ]);
    ?>
	 		
<?php echo $form->field($model,'comments')->textarea(['rows' => 6]); ?>
	 		

    	
    </div>
			<div class="form-group">
				<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
  <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Add') : Yii::t('app', 'Update'), ['id'=> 'goal-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 				</div>
			</div>
<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>


