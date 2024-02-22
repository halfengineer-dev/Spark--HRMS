<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'HealthCard'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Import');
?>

<div class="wrapper">
	<div class="card">
		<div class="resume-import page-head">
			<h1>Insurance File Import</h1>
		</div>
	</div>
	<div class="content-section clearfix card">
		<div class="card-body">
			<?php
$form = TActiveForm::begin([
    'id' => 'import-form',
    'options' => [
        'class' => 'row'
    ]
]);
?>
        <div class="col-md-6 offset-md-2">
            <?php // echo $form->errorSummary($import)?>
            <?=$form->field($import, 'file')->fileInput()->label('File')?>
            <?=Html::submitButton ( 'Import', [ 'class' => 'btn  btn-success','name' =>'Import button'] )?>
        </div>
			 <div class="col-md-4 mt-4">
			<h5>Instuctions</h5>
			<ul>
			<li>Upload the csv file format.
			</li>
			<li>Make sure employee IDs must be correct.
			</li>
			</ul>
			 </div>

		<?php TActiveForm::end ()?>
</div>
	</div>


</div>


