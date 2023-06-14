<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\AccessCard */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Attendances'),
    'url' => [
        '/attendance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Access Cards'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="access-card-view">
					<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'access-card-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('user_id')
            ],
            'card_id',
            'issue_date:date',
            'valid_till:date',
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            [
                'attribute' => 'issue_card',
                'value' => $model->getIssuecard(),
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


		</div>
	</div>
<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>
<?php if(User::hasAccess(1000,'HR')){?>
<div class="card">
		<div class="card-body">
			<div class="access-card-panel">

<?php
    $this->context->startPanel();
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
</div>
		</div>
	</div>
<?php }?>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
