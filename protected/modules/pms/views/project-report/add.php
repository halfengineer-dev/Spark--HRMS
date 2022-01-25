<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectReport */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Reports'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
        <div class="project-report-create">
        	<?=  \app\components\PageHeader::widget(["model"=>$model->project]); ?>
        </div>

	</div>

	<div class="content-section clearfix card">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


