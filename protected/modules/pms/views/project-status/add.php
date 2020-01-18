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
	<div class="card">

		<div class="project-status-create card-body">
	<?=  \app\components\PageHeader::widget(["model"=>$model->project]); ?>
</div>

</div>

	<div class="content-section clearfix card">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


