<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\attendance\models\search\Record */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index');*/
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Records'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
			<div class="card">
			<div class="record-index">
			<?=  \app\components\PageHeader::widget(); ?>
			 <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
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

<?php
yii\bootstrap\Modal::begin([
    'id' => 'modal',
    'size' => 'modal-lg',
    'header' => '<strong>Update  Attendence</strong>'
]);
yii\bootstrap\Modal::end();

$this->registerJs("$(function() {
   $('.openModal').click(function(e) {
     e.preventDefault();
     $('#modal').modal('show').find('.modal-body').load($(this).attr('href'));
   });
});");
?>

