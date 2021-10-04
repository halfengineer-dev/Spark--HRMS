<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\review\models\My */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Mine'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="my-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'my-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'performance',
                'format' => 'raw',
                'value' => $model->getPerformance()
            ],
            [
                'attribute' => 'workload',
                'format' => 'raw',
                'value' => $model->getWorkLoad()
            ],
            [
                'attribute' => 'training_ability',
                'format' => 'raw',
                'value' => $model->getTrainingAbility()
            ],
            [
                'attribute' => 'attitude',
                'format' => 'raw',
                'value' => $model->getAttitude()
            ],
            [
                'attribute' => 'communication',
                'format' => 'raw',
                'value' => $model->getCommunication()
            ],
            [
                'attribute' => 'punctuality',
                'format' => 'raw',
                'value' => $model->getPunctuality()
            ],
            // [
            // 'attribute' => 'manegerial_ability',
            // 'format' => 'raw',
            // 'value' => $model->getManegerialAbility()
            // ],
            // 'training_required:html',
            // 'data:html',
            /*
             * [
             * 'attribute' => 'state_id',
             * 'format'=>'raw',
             * 'value' => $model->getStateBadge(),],
             * [
             * 'attribute' => 'type_id',
             * 'value' => $model->getType(),
             * ],
             */
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('goal_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            'created_on:datetime'
        ]
    ])?>
    <div class="row">
				<div class="col-md-4">
					<h5>New Skills</h5>
    <?= nl2br($model->new_skill)?>
    </div>
				<div class="col-md-4">
					<h5>Proactive Action</h5>
    <?= nl2br($model->proactive_action)?>
     </div>

				<div class="col-md-4">
					<h5>Manager Review</h5>
    <?= nl2br($model->manager_review)?>
    </div>
				<div class="col-md-4">
					<h5>Achievements</h5>
    <?= nl2br($model->others)?>
    	</div>
				<div class="col-md-4">
					<h5>Suggestions</h5>
    <?= nl2br($model->suggestion)?>
     </div>
			</div>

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
			<div class="my-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	
<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
