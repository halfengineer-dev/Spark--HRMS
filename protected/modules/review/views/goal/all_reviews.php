<?php
use app\modules\review\models\Goal;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Goal */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goals'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Reviews');
?>
<div class="wrapper">
	<div class="card">
		<div class="goal-index">
               		<?=\app\components\PageHeader::widget(['title' => 'Reviews']);?>
        </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="content-section">

		<?php

echo $this->render('_ajax-grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel,
    'id' => Goal::STATE_INREVIEW
]);
?>
</div>
		</div>
	</div>
</div>