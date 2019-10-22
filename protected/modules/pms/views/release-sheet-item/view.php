<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ReleaseSheetItem */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Release Sheet Items'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="release-sheet-item-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php
    echo \app\components\TDetailView::widget([

        'id' => 'release-sheet-item-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id')
            ],
            [
                'attribute' => 'platform_id',
                'value' => $model->getPlatform(),
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('platform_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
            'comment:html',
            [
                'attribute' => 'release_sheet_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('release_sheet_id')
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
        <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>
	<div class=" panel ">
		<div class=" panel-body ">
			<div class="release-sheet-item-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
