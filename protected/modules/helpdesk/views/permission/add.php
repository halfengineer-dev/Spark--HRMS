<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Permission */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Helpdesk'), 'url' => ['/helpdesk']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Permissions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="permission-create">
	<?=  \app\components\PageHeader::widget(['title' => 'Permission']); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


