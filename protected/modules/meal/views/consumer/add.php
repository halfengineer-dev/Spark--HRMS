<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Consumer */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meals'), 'url' => ['/meal']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Consumers'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="consumer-create">
			<?=  \app\components\PageHeader::widget(); ?>
		</div>
	</div>

	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>


