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
			<?=\app\components\PageHeader::widget(); ?>
		</div>
	</div>
	<div class="card">
		<div class="container card-body app-list">
			<ul class="p-0">
				<?php

            foreach ($apps->each() as $model) {
	            $faviconUrl = $model->getFavicon($model->url);
	            if (!$faviconUrl) {
		            $faviconUrl = $this->theme->getUrl('img/icon2.png');
	            }
            ?><li><a href="<?= $model->url ?>" target="_blank">
						<span>
							<img src="<?= $faviconUrl ?>" />
						</span>
						<h3><?= $model->title ?></h3>
					</a>
				</li>
				<?php } ?>
			</ul>
		</div>
	</div>
</div>