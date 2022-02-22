<?php
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Goal */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews card'),
    'url' => [
        '/review'
    ]
];

?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">
			<div class="goal-index">
				<?=  \app\components\PageHeader::widget(['title' =>'Review']); ?>
			</div>
		</div>
		<div class="card ">
			<div class="card-body">
				<div class="content-section">

<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Pending Goals',
            'url' => $searchModel->getUrl('pending-goals')
        ],
        [
            'label' => 'Expired Goals',
            'url' => $searchModel->getUrl('expired-goals')
        ],
        [
            'label' => 'All Reviews',
            'url' => $searchModel->getUrl('all-reviews')
        ],
        [
            'label' => 'Pending HR Review',
            'url' => $searchModel->getUrl('hr-review')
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
