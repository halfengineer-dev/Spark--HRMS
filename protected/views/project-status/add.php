<?php

/* @var $this yii\web\View */
/* @var $model app\models\ProjectStatus */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Statuses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="project-status-create">
	<?=  \app\components\PageHeader::widget(['model'=> $project,'showActions' => false]); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model,'id' => !empty($id) ?  $id : null ] )?></div>
</div>


