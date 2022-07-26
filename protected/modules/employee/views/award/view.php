<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Award */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Awards'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="award-view">
			<?php

echo \app\components\PageHeader::widget([
    'model' => $model
]);
?>



		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'award-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'title',
            /* 'content:html', */
            [
                'attribute' => 'event_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('event_id')
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('employee_id')
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            [
                'attribute' => 'period_id',
                'format' => 'raw',
                'value' => $model->getPeriod()
            ],
            [
                'attribute' => 'amount',
                'format' => 'raw',
                'value' => $model->amount
            ],
           /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
           // 'remark:html',
            'created_on:datetime',
            'paid_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php

echo $model->content;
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
<?php if (User::hasAccess(5000, 'HR')) {?>
	<div class="card">
		<div class="card-body">
			<div class="award-panel">

<?php
    $this->context->startPanel();
    $this->context->addPanel('Similar', 'similar', 'Award', $model, null, false);
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
				</div>
		</div>
	</div>

<?php }?>
		<?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>

</div>
