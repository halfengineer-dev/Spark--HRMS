<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\announcement\models\PostUser */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Announcements'), 'url' => ['/announcement']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Post Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">

		<div
			class="post-user-create card-body">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix card">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


