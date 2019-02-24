<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Task */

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
	<div class="panel panel-info">
		<div class="panel-heading">
	  <?= \app\components\PageHeader::widget(['title' => 'Conclusion']); ?>
   </div>
		<div class="panel-body">
		
		
		<header class="panel-heading">
                 <?php echo strtoupper('Add '.Yii::$app->controller->action->id); ?>
               </header>

<?php
$form = TActiveForm::begin([
    'id' => 'task-form'
]);
?>


<div class="col-md-8">	    
	    <?php echo  $form->field($model, 'conclusion')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 9 ],'preset' => 'basic' ] );?>
</div>
<div class="col-md-4">
	<div class="row">
		<?php
            /* echo $form->field($time, 'estimated_time')->widget(TimePicker::className(), [
                'name' => 'estimated_time',
                'pluginOptions' => [
                    'showMeridian' => false,
                    'defaultTime' => date('00:00')
                ],
                'addonOptions' => [
                    'asButton' => true,
                    'buttonOptions' => [
                        'class' => 'btn btn-success'
                    ]
                ]
            ]) */?>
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