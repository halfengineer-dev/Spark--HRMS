<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\Claim */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Hris'), 'url' => ['/hris']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Claims'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="claim-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


