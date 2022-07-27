<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Family */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Families'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="family-view">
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
        'id' => 'family-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'full_name',
            [
                'attribute' => 'relation',
                'value' => $model->getFamilyRelation()
            ],
            'contact:clickToCall',
            'address',
            'emergency:boolean',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
           /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('employee_id')
            ]
        ]
    ])?>
		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
	</div>


<?php if(User::hasAccess(5000,'HR')){?>
	<div class="card">
		<div class="card-body">
			<div class="family-panel">

<?php
    $this->context->startPanel();
    $this->context->addPanel('Call History', 'callHistory', 'Log', $model, null, false);
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

    $this->context->endPanel();
    ?>
				</div>
		</div>
	</div>
<?php }?>
<?= CommentsWidget::widget(['model' => $model]);?>

</div>
