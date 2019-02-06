<?php

/* @var $this yii\web\View */
/* @var $model app\models\ProjectSkill */

/* $this->title = Yii::t('app', 'Add'); */


$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Skills'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="project-skill-create">
	<?=  \app\components\PageHeader::widget(['model'=> $project,'showActions' => false]); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model,'id' => !empty($id) ?  $id : null ] )?></div>
</div>


