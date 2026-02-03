<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Fine */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employee'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Fines'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">

		<div class="fine-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix card">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


