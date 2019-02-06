<?php

/* @var $this yii\web\View */
/* @var $model app\models\Project */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-heading">
	<?=  \app\components\PageHeader::widget(); ?>
       </div>
		<div class="panel-body">
		<?= $this->render ( '_form', [ 'model' => $model,'files' => $file ] )?>
	</div>
	</div>
</div>
