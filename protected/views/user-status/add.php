<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\UserStatus */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', ''), 'url' => ['/']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="user-status-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


