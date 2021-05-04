<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\WfhRequest */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Assets'), 'url' => ['/asset']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Wfh Requests'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="wfh-request-create">
			<?=  \app\components\PageHeader::widget(['title' => 'WFH Requests']); ?>
		</div>
	</div>

	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>


