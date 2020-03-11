<?php
use app\base\BasePageHeader;
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */

/* $this->title = Yii::t('app', 'Add'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Ticket'),
    'url' => [
        '#'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'conclusion');

?>

<div class="wrapper">
	<div class="card">
		<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
   </div>
	<div class="card">
		<header class="card-header">
                <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
             </header>

		<div class="card-body">
<?php
$form = TActiveForm::begin([
    'id' => 'ticket-form',
    'options' => [
        'class' => 'row'
    ],
    'enableClientValidation' => false
]);
?>
<div class="col-md-6 offset-md-3">

<?php
echo $form->field($model, 'actual_time')->widget(TimePicker::classname(), [
    'options' => [
        'placeholder' => 'Enter actual time...'
    ],
    'pluginOptions' => [
        'format' => 'HH:ii',
        'autoclose' => true,
        'showMeridian' => false,
        'defaultTime' => date('00:00')
    ]
]);
?>

 <?php
echo $form->field($model, 'conclusion')->textarea();
?> 

 <div class="text-center">
   	 <?= Html::submitButton(Yii::t('app', 'Save') , ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
    </div>
			</div>

<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>