<?php


use app\components\TActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */

/* $this->title = Yii::t('app', 'Update {modelClass}: ', [
    'modelClass' => 'Agreement',
]) . ' ' . $model->title; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Agreements'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class=" panel ">
		<div
			class="agreement-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix panel">
	 <?php
    $form = TActiveForm::begin([
        'id' => 'agreement-form'
    ]);

    echo $form->errorSummary($model);
    ?>  
    <div class="col-md-12">
     <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 12 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
    </div>
    <?php TActiveForm::end(); ?>
	</div>
</div>

