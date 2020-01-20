<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\attendance\models\search\Holiday */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Attendances'),
    'url' => [
        '/attendance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Holidays'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
		<div class="card">
	<div class="holiday-index">
	<?=  \app\components\PageHeader::widget(); ?>
	</div>

		</div>
		<div class="card">
		<header class="card-header head-border">   
		  <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			<div class="card-body">
			<div class="content-section clearfix">
			<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>


