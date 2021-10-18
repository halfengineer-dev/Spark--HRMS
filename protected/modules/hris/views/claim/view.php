<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use function GuzzleHttp\default_user_agent;
/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\Claim */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Hris'),
    'url' => [
        '/hris'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Claims'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="claim-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'claim-detail-view',
        'model' => $model,
        'columns' => 2,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'description:html',*/
            [
                'attribute' => 'benefit_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('benefit_id', true)
            ],
            'date:date',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('user_id'),
                'visible' => User::isAdmin() || User::hasDepartment("HR")
            ],
            'amount',
            'for_date:date',
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
//             [
//                 'attribute' => 'type_id',
//                 'value' => $model->getType()
//             ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>

<?php  echo $model->description;?>

		</div>
	</div>
    <?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions(),
        'visible' => User::isAdmin() || User::hasDepartment("HR")
    ]);
    ?>


	<div class="card">
		<div class="card-body">
			<div class="claim-panel">

<?php
if (User::isAdmin() || User::hasDepartment('HR')) {
    $this->context->startPanel();
    $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->addPanel('Files', 'files', 'files', $model /* ,null,true */);
    $this->context->endPanel();
}
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->addPanel('Files', 'files', 'files', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
