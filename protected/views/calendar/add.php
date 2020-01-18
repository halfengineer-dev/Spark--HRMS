<?php

/* @var $this yii\web\View */
/* @var $model app\models\Calendar */

/* $this->title = Yii::t('app', 'Add'); */
use app\base\TPageHeader;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Calendars'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="calendar-create">
			<?=  TPageHeader::widget(); ?>
		</div>

	</div>

	<div class="content-section clearfix card">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


