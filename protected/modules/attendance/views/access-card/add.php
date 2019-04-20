<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\AccessCard */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Attendances'), 'url' => ['/attendance']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Access Cards'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="access-card-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


