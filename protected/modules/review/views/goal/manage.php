<?php
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Goal */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews Panel'),
    'url' => [
        '/review'
    ]
];

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class="goal-index panel-body">
				<?=  \app\components\PageHeader::widget(['title' =>'Review']); ?>
			</div>
		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">

<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Pending Goals',
            'url' => $searchModel->getUrl('pending-goals')
        ],
        [
            'label' => 'All Reviews',
            'url' => $searchModel->getUrl('all-reviews')
        ],
        [
            'label' => 'Pending Reviews',
            'url' => $searchModel->getUrl('pending-reviews')
        ],
        [
            'label' => 'Self Feedback',
            'url' => $searchModel->getUrl('self-feedback')
        ]
    ]
]);
?>
</div>
			</div>
		</div>
	</div>

</div>
