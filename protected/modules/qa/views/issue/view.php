<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Issue */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qa'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Issues'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="issue-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-sm-6">

					<div class="card-header">
						<h4>Description :</h4>
					</div>
					<div class="card-body">
						<p><?php  echo HtmlPurifier::process($model->description);?></p>
					</div>
				</div>

				<div class="col-sm-6">
		 <?php

echo \app\components\TDetailView::widget([
    'id' => 'issue-detail-view',
    'model' => $model,
    'options' => [
        'class' => 'table table-bordered'
    ],
    'attributes' => [
        'id',
        'url:url',
        'steps_to_reproduce:html',
            /*'title',*/
            /*'description:html',*/
           /*  [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			], */
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
            'attribute' => 'test_request_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('test_request_id')
        ],
        [
            'attribute' => 'frequency',
            'value' => $model->getFrequency()
        ],
        [
            'attribute' => 'priority_id',
            'format' => 'raw',
            'value' => $model->getPriority()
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
        'states' => $model->getStateOptions()
    ]);
    ?>
	<div class="card">
		<div class="card-body">
			<div class="issue-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
