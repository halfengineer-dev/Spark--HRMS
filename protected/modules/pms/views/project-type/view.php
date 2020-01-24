<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectType */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Types'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
        <div class="project-type-view">
			<?php echo BasePageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class="card">
		<div class="card-body">
            <div class="row">
			<div class="col-md-6">
                <div class="card-header">
                <h4>Description :</h4>
			</div>
            <div class="card-body">
            <p><?php  echo $model->description;?></p></div>
            </div>
			<div class="col-md-6">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'project-type-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            /*'description:html',
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>
		</div>
	</div>
</div>
	<div class="card">

<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>

	<div class="card">
		<div class="card-body">
			<div class="project-type-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Projects', 'projects', 'Project', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>

