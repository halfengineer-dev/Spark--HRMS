<?php

use yii\helpers\Url;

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
        'review'
    ]
];

?>
<div class="wrapper">
	<div class="card-body  table-responsive">
		<a href="<?php echo $model->getUrl('pdf',$model->id)?>"
			class=" btn btn-xs btn-primary pull-right"> <i
			class="fa fa-download append-icon"></i> PDF
		</a>
		<a href="<?php echo Url::toRoute(['/review/goal/review-package','id'=> $model->id])?>"
			class=" btn btn-xs btn-success pull-right mr-2"> <i
			class="fa fa-plus append-icon"></i> Review Package
		</a>

	</div>
	<div class="card">
		<div class="card-body">
			<div class="content-section">
				 <?php echo $output; ?>

			</div>
		</div>
	</div>
</div>

