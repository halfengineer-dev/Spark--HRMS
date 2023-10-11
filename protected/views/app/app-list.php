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
        ?>
        
       
        
       
        <li class="position-relative p-2">
 <?php
		//TODO
        $res = $model->check();
        if (! $res) {
            ?>
<!-- <span class=" position-absolute text-danger"> <i class="fa fa-times "></i></span>-->
<?php }?>

 <a href="<?= $model->url ?>" target="_blank">
        <?php if(!empty($model->icon)){?>
        			 <span> <img src="<?= $model->getImageUrl() ?>" />
					</span>
					<?php }?>
						<h3><?= $model->title ?></h3>
				</a>
				</li>
				<?php } ?>
			</ul>
		</div>
	</div>
</div>
