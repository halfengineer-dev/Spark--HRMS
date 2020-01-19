<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\qa\models\search\TestCaseType */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qa'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Test Case Types'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">

			<div class="test-case-type-index card-body">

<?=  \app\components\PageHeader::widget(); ?>


  </div>

		</div>
		<div class="card">
			<header class="card-header head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			<div class="card-body">
				<div class="content-section clearfix">
			
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>

</div>

