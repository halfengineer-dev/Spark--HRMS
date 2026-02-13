<?php


/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Accomodation */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Travels'), 'url' => ['/travel']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Accomodations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class="card">
		<div class="accomodation-update">
			<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
		</div>
	</div>
	<div class="card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>

