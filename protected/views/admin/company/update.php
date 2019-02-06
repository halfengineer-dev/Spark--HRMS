<?php


/* @var $this yii\web\View */
/* @var $model app\models\Company */

/* $this->title = Yii::t('app', 'Update {modelClass}: ', [
    'modelClass' => 'Company',
]) . ' ' . $model->title; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	
		<div class="company-update">
		<div class="panel panel-info ">
	   <div class="panel-heading"><?=  \app\components\PageHeader::widget(['model' => $model]); ?></div>
	
	


	<div class="panel-body">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>

</div>
</div>
