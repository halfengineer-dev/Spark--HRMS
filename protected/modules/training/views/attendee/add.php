<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\training\models\Attendee */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Trainings'), 'url' => ['/training']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Attendees'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div
			class="attendee-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


