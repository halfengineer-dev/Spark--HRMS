<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\ReleaseSheetItem */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Release Sheet Items'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="release-sheet-item-index">

<?=  \app\components\PageHeader::widget(['title'=>'Release Sheet Today']); ?>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
  </div>

		</div>
		<div class="panel panel-margin">
			<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			<div class="panel-body">
				<div class="content-section clearfix">
					
		<?php echo $this->render('_ajax-grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>

</div>

