<?php

/* @var $this yii\web\View */
/* @var $model app\models\Task */

/* $this->title = Yii::t('app', 'Add'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        '#'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $project,
    'url' => $project->getUrl()
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');

?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-heading">
	  <?= \app\components\PageHeader::widget(['model'=> $project , 'showActions' => false]); ?>
	  
   </div>


		<div class="panel-body">
		<?= $this->render ( '_form', [ 'model' => $model , 'id' => !empty($id) ?  $id : null ] )?>
	</div>
	</div>
</div>

