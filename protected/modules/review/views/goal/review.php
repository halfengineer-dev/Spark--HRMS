<?php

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
	<div class="user-index"></div>

	<div class="panel-body  table-responsive">
		<a href="<?php echo $model->getUrl('pdf',$model->id)?>
			class=" btn
			vd_btn btn-xsvd_bg-greenpull-right"> <i
			class="fa fa-download append-icon"></i> PDF
		</a>

	</div>
	<div class="panel panel-margin">
		<div class="panel-body">
			<div class="content-section clearfix">
				 <?php echo $output; ?>

			</div>
		</div>
	</div>
</div>

