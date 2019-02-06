<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ProjectInvoice */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $project,
    'url' => $project->getUrl()
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">

	<div class="project-invoice-create">
		<div class="panel panel-info">
			<div class="panel-heading">
	  <?=  \app\components\PageHeader::widget(['model'=> $project , 'showActions' => false]); ?>
     </div>



			<div class="panel-body">

		<?= $this->render ( '_form', [ 'model' => $model ] )?>
	</div>
		</div>
	</div>
</div>


