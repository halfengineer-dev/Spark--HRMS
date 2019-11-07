<?php

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ClientFeedback */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Client Feedbacks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="client-feedback-create">
	<?=  \app\components\PageHeader::widget(["model"=>$model->project]); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


