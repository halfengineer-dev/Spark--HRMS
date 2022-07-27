<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\HealthCard */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Health Cards'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="health-card-view">
					<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'health-card-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'card',
            'company',
            'expiring_on:date',
            'relation',
            'insured_name',
            'created_on:datetime',
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('employee_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php echo $model->description; ?>


		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
	</div>


<?php if(User::hasAccess(1000,'HR')){?>
	<div class="card">
		<div class="card-body">
			<div class="health-card-panel">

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
