<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\vaccination\models\Record */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Vaccinations'),
    'url' => [
        '/vaccination'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="record-create">
			<?=  \app\components\PageHeader::widget(); ?>
		</div>
	</div>

	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
</div>


