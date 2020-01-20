<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\ProjectStatus */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
		<div class="card">
			<div class="project-status-index card-body">
			<?=  \app\components\PageHeader::widget(["title"=> "Project Status"]); ?>
			 </div>
		</div>
		<div class="card">

			<div class="content-section clearfix">
				<header class="card-header head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>

				<div class="card-body">
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>

