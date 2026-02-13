<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\travel\models\search\Request */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Travels'),
    'url' => [
        '/travel'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="card">
		<div class="request-index">
			<?=  \app\components\PageHeader::widget(['title' => Yii::t('app', 'Travel Requests')]); ?>
			</div>


	</div>
	<div class="card">
		<header class="card-header"> 
			  <?php echo strtoupper(Yii::$app->controller->action->id); ?> 
			</header>
		<div class="card-body">
			<div class="content-section clearfix">
					<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
				</div>
		</div>
	</div>
</div>

