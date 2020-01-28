<?php

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Project */

/*
 * $this->title = Yii::t('app', 'Update {modelClass}: ', [
 * 'modelClass' => 'Project',
 * ]) . ' ' . $model->title;
 */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $model->title,
    'url' => [
        'view',
        'id' => $model->id
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class="card">
		<div class="project-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>

	<div class="content-section clearfix card">
		<div class="page-head">
			<h4>Pending  Task</h4>
		</div>
		<?= $this->render ( '../task/_ajax-grid', [ 'searchModel' => $searchModel,'dataProvider' => $dataProvider] )?></div>
</div>

