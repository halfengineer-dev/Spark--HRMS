<?php

/* @var $this yii\web\View */
/* @var $model app\models\User */

/*
 * $this->title = Yii::t('app', 'Update {modelClass}: ', [
 * 'modelClass' => 'User',
 * ]) . ' ' . $model->id;
 */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $model->id,
    'url' => [
        'view',
        'id' => $model->id
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
<div class="user-update">
  <div class="panel panel-info">
    <div class="panel-heading">
    <?=  \app\components\PageHeader::widget(['model' => $model]); ?>
   </div>

	<div class="panel-body">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>
</div>
</div>
