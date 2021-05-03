<?php
use app\base\BasePageHeader;
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* $this->title = Yii::t('app', 'Add'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Wfh'),
    'url' => [
        '#'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'conclusion');

?>
<div class="wrapper">
	<div class="card">

<header class="card-header">
                 <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'income-type-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    // echo $form->errorSummary($model);
    ?>
	<div class="col-md-6 offset-md-3">
	
	    <?php echo  $form->field($model, 'conclusion')->textarea(['rows' => '6']);?> 	
 <div class="form-group text-center">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'income-type-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>
	  
    <?php TActiveForm::end(); ?>

</div>

</div>
</div>