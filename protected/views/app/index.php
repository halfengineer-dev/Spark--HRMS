<?php
use app\models\App;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\App */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Apps'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="card">
		<div class="app-index">
			<?=  \app\components\PageHeader::widget(); ?>
		</div>
	</div>
	<div class="card">
		<div class="card-body app-list">
			<ul class="p-0">
			<?php foreach ($dataProvider->getModels() as $model) {?>
				<li><a href="<?= $model->getUrl()?>"> <img
						src="<?php

    echo $this->theme->getUrl('img/icon2.png')?>" />
						<h3><?= $model->title?></h3>
				</a></li>
				<?php }?>
			</ul>
		</div>
	</div>
	<div class="card d-none">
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

