<?php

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
$this->params['breadcrumbs'][] = Yii::t('app', 'Expired');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="goal-index">
               		<?=  \app\components\PageHeader::widget(['title' => 'Goals pending before : ' . $endDateBefore]); ?>                
        </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="content-section">
		
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
		</div>
	</div>
</div>