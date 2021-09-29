<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Goal */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goals'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="goal-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row mr0">
			<?php if (!empty($model->reviewFeed)){?>
					<?php if( $model->reviewFeed->data != null ) { ?>
				<div class="col-3">
					<?php echo $model->reviewFeed->getFormattedContent(); ?>			
		      </div>
				<div class="col-md-9">
		<?php } else { ?>
		<div class="col-md-12">
<?php } }?>
	 <?php

echo \app\components\TDetailView::widget([
    'id' => 'goal-detail-view',
    'model' => $model,
    'options' => [
        'class' => 'table table-bordered'
    ],
    'attributes' => [
        'id',
        'title',
        'start_date:date',
        'end_date:date',
        'primary_targets:html',
        'secondary_targets:html',
        'other_targets:html',
        [
            'attribute' => 'final_rating',
            'format' => 'raw',
            'value' => ($model->final_rating != 0) ? $model->final_rating : $model->getFinalRating(),
            'visible' => User::hasDepartment('HR')
        ],
        'comments:html',
        [
            'attribute' => 'type_id',
            'value' => $model->getType()
        ],
        [
            'attribute' => 'manager_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('manager_id')
        ],
        [
            'attribute' => 'user_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('user_id')
        ],
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('created_by_id')
        ],
        'created_on:datetime'
    ]
])?>
		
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
				<div class="goal-panel">

<?php
$this->context->startPanel();
if (User::isAdmin() || User::hasDepartment('HR')) {
    $this->context->addPanel('Feedbacks', 'feedbacks', 'Feedback', $model);
    $this->context->addPanel('Packages', 'employeePackages', 'Package', $model);
}
$this->context->addPanel('Previous', 'previousAll', 'Goal', $model ,null, false);
$this->context->addPanel('Self-Feedback', 'mies', 'My', $model, null, false);
if (User::isAdmin() || User::hasDepartment('HR')) {
    $this->context->addPanel('Feeds', 'feeds', 'Feed', $model);
}
$this->context->endPanel();
?>
				</div>
			</div>
		</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

		
