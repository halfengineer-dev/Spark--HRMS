<?php


use app\base\TPageHeader;

/* @var $this yii\web\View */
/* @var $model app\models\Favorite */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Favorites'), 'url' => ['/favorite']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class=" panel ">
		<div
			class="favorite-update">
	<?=  TPageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix panel">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>

