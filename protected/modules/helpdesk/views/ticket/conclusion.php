<?php
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;
use app\base\BasePageHeader;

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
	<div class="panel panel-info">
	<div class="panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
	</div>
   </div>
		<div class="panel">
			<header class="panel-heading">
                 <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
               </header>

<div class="panel-body">
<?php
$form = TActiveForm::begin([
    'id' => 'ticket-form',
    'enableClientValidation' => false
]);
?>


<div class="col-md-8">	    
	    <?php echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 9 ],'preset' => 'basic' ] );?>
</div>
			<div class="col-md-4">
				<div class="row">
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
	</div>
			</div>
			<div class="form-group clearfix">
				<div class="col-md-12 text-right">
    <?= Html::submitButton(Yii::t('app', 'Save') , ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
    </div>
			</div>
<?php TActiveForm::end(); ?>
		</div>
	</div>
	</div>