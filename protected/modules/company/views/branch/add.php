<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Branch */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['/company']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Branches'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="branch-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


