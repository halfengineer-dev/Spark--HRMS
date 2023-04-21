<?php

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Feedback */

/*
 * $this->title = Yii::t('app', 'Update {modelClass}: ', [
 * 'modelClass' => 'Feedback',
 * ]) . ' ' . $model->id;
 */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feedbacks'),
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
	<div class="card">
		<div class="feedback-update">
    <?=  \app\components\PageHeader::widget(['model' => $model, 'showToolbar' =>true]); ?>
    </div>
	</div>


	<div class="content-section clearfix card">
        <?= $this->render ( '_form', [ 'model' => $model] )?></div>
</div>

