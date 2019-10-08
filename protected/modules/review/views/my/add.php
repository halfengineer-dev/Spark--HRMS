<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\review\models\My */

/* $this->title = Yii::t('app', 'Add');*/
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Reviews'), 'url' => ['/review']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Mine'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="my-create">
	<?=  \app\components\PageHeader::widget(['title' => 'Mine']); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


