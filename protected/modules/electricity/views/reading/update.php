<?php

/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Reading */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Electricities'),
    'url' => [
        '/electricity'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Readings'),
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
		<div class="reading-update">
			<?=\app\components\PageHeader::widget(['model' => $model]);?>
		</div>
	</div>
	<div class="card">
		<?=$this->render('_form', ['model' => $model])?>
	</div>
</div>

