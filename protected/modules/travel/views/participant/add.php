<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\travel\models\Participant */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Travels'), 'url' => ['/travel']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Participants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="participant-create">
			<?=  \app\components\PageHeader::widget(); ?>
		</div>
	</div>

	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>


