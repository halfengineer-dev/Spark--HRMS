<?php
use app\base\BasePageHeader;
use app\components\TActiveForm;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* $this->title = Yii::t('app', 'Add'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Task'),
    'url' => [
        '#'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'conclusion');

?>

<div class="wrapper">
	<div class="card">
	<div class="card-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	 <div class="card">
	 <header class="card-header">
                 <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
     </header>
	
     
<div class="card-body">
<?php
$form = TActiveForm::begin([
    'id' => 'task-form',
    'options'=>[
        'class'=>'row'
    ],
    'enableClientValidation' => false
]);
?>


<div class="col-md-6">	    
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
	    <?php echo  $form->field($model, 'conclusion')->textarea(['rows' => '6']);?>
			
			</div>
			
			<div class="col-md-6">
			<div class="card task-conclusion">
				<h3>Guidelines:</h3>
    			<div class="card-body">
    				<ul>
    					<li>Describe briefly the work which you performed in the task.</li>
            			<li>Mention your Actual time of the performed task.
            			</li>
            		</ul>
    			</div>
			</div>
			
			
			
			
			</div>
			<div class="form-group clearfix">
				<div class="col-md-12 text-right">
    <?= Html::submitButton(Yii::t('app', 'Save') , ['id'=> 'task-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'name' => 'save-data', 'value' => 'save'] ) ?>
    </div>
			</div>
<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>