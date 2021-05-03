<?php


/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\WfhRequest */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Assets'), 'url' => ['/asset']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Wfh Requests'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class="card">
		<div class="wfh-request-update">
			<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
		</div>
	</div>
	<div class="card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>

