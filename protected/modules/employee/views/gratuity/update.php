<?php

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gratuity */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Gratuity'),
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
		<div class="gratuity-update">
			<?=\app\components\PageHeader::widget(['model' => $model]);?>
		</div>
	</div>
	<div class="card">
		<?=$this->render('_form', ['model' => $model])?>
	</div>
</div>

