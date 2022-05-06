<?php
use yii\jui\Tabs;
use yii\helpers\Url;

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
				<?=\app\components\PageHeader::widget(['title' => 'Review']);?>
			</div>
		</div>
		<div class="card ">
			<div class="card-body">
				<div class="content-section">

<?php
$this->context->startPanel();

$this->context->addPanelUrl('Pending Goals', Url::toRoute([
    'goal/pending-goals'
]));

$this->context->addPanelUrl('Expired Goals', Url::toRoute([
    'goal/expired-goals'
]));

$this->context->addPanelUrl('All Reviews', Url::toRoute([
    'goal/all-reviews'
]));

$this->context->addPanelUrl('HR Review', Url::toRoute([
    'goal/hr-review'
]));

$this->context->addPanelUrl('Self Feedback', Url::toRoute([
    'goal/self-feedback'
]));

$this->context->endPanel();
?>
</div>
			</div>
		</div>
	</div>

</div>
