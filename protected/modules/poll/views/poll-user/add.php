<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\PollUser */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Polls'), 'url' => ['/poll']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Poll Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="poll-user-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


