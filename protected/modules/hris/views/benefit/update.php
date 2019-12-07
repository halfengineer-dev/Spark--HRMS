<?php


/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\Benefit */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Hris'), 'url' => ['/hris']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Benefits'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class=" panel ">
		<div
			class="benefit-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix panel">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>

