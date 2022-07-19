<?php
use app\components\PageHeader;
use app\components\TDetailView;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Branch */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Companies'),
    'url' => [
        '/company'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Branches'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="branch-view">
					<?php

    echo PageHeader::widget([
        'model' => $model
    ]);
    ?>
				</div>
			</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo TDetailView::widget([
        'id' => 'branch-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            /*'title',*/
            'open_date:date',
            'address',
            'country',
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php

?>
	</div>
</div>
	<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>
	<div class="card">
				<div class="card-body">
					<div
						class="branch-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>



<?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>

</div>
