<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\payroll\models\SalarySlip */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Payrolls'),
    'url' => [
        '/payroll'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Salary Slips'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="salary-slip-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


