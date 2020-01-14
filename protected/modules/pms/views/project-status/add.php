<?php

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="project-status-create">
	<?=  \app\components\PageHeader::widget(["model"=>$model->project]); ?>
</div>

<div class="text-red">
				<h4><?= $message ?></h4>
			</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


