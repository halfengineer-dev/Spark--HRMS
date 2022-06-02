<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gratuity */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Gratuity'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="gratuity-create">
			<?=\app\components\PageHeader::widget(['title' => 'Gratuity']);?>
		</div>
	</div>

	<div class="content-section clearfix card">
		<?=$this->render('_form', ['model' => $model])?>
	</div>
</div>


