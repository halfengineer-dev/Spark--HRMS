<?php

use yii\helpers\Html;
use app\base\TPageHeader;


/* @var $this yii\web\View */
/* @var $model app\models\UserStatus */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', ''), 'url' => ['/']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Status'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">

		<div
			class="user-status-create">
	<?=  TPageHeader::widget(['title' => "User Status :" . $model->createdBy ]); ?>
</div>

	</div>

	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


