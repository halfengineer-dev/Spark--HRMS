<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\training\models\Feedback */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Trainings'), 'url' => ['/training']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Feedbacks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="feedback-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


