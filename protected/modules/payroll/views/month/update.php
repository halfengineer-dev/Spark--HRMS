<?php

/* @var $this yii\web\View */
/* @var $model app\modules\payroll\models\Month */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Payrolls'),
    'url' => [
        '/payroll'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Months'),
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
	<div class=" panel ">
		<div class="month-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix panel">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>

