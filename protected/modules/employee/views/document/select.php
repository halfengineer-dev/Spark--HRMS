<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\search\Template */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
	'label' => Yii::t('app', 'Employees'),
	'url' => [
		'/employee'
	]
];
if (isset($employee)) {
	$this->params['breadcrumbs'][] = [
		'label' => $employee->full_name,
		'url' => $employee->getUrl()
	];
}
$this->params['breadcrumbs'][] = [
	'label' => Yii::t('app', 'Select Template'),
	'url' => [
		'select',
		'id' => $employee->id
	]
];
?>
<div class="wrapper">
	<div class="card">
		<div class="template-index">
			<?= \app\components\PageHeader::widget([
				'title' => Yii::t('app', 'Select Template') . (isset($employee) ? ' - ' . Html::encode($employee->full_name) : '')
			]); ?>
		</div>
	</div>
	<div class="card">
		<header class="card-header d-flex justify-content-between align-items-center">
			<span><i class="fa fa-file-text-o me-2"></i><?= Yii::t('app', 'Select Template') ?></span>
			<?php if (isset($employee) && !empty($employee->company)) { ?>
				<span class="badge bg-primary text-white"><i class="fa fa-building me-1"></i><?= Html::encode($employee->company) ?></span>
			<?php } ?>
		</header>
		<div class="card-body">
			<div class="content-section">

				<?php

				echo $this->render('_grid-select', [
					'dataProvider' => $dataProvider,
					'searchModel' => $searchModel,
					'id' => $employee->id
				]);
				?>
			</div>
		</div>
	</div>
</div>