<?php

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Record */

/*
 * $this->title = Yii::t('app', 'Update {modelClass}: ', [
 * 'modelClass' => 'Record',
 * ]) . ' ' . $model->id;
 */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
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
	<div class="content-section clearfix card">
		<?= $this->render ( '_update', [ 'model' => $model ] )?></div>
</div>
<?php
yii\bootstrap5\Modal::begin([
    'id' => 'modal',
    'size' => 'modal-lg',
    'title' => 'Update  Attendence'
]);
yii\bootstrap5\Modal::end();

$this->registerJs("$(function() {
   $('.openModal').click(function(e) {
     e.preventDefault();
     $('#modal').modal('show').find('.modal-body').load($(this).attr('href'));
   });
});");
?>
