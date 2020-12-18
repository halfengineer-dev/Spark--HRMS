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
	<div class="card">

		<div class="release-sheet-item-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class="card">
		<div class="card-body">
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
                'value' => $model->getRelatedDataLink('project_id', true)
            ],

            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                // 'filter' => isset($searchModel) ? $searchModel->getMilestoneOptions() : null,
                'value' => function ($data) {
                    return isset($data->milestone) ? $data->milestone : '';
                }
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
                'label' => 'Last Release',
                'value' => $model->getReleases()->one() ?? ''
            ],
            'release_date:date',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            [
                'label' => 'Project Task',
                'value' => $model->getProjectTasksQuery()->count()
            ],
            [
                'label' => 'Testing Count',
                'value' => $model->project->getUnapprovedGitMergesCount()
            ],
            [
                'label' => 'Work Done',
                'value' => $model->getReleaseTime()
            ],
            [
                'label' => 'Merge Count',
                'value' => $model->getReleaseTime()
                ],
            /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
            'comment:html',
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
	<div class="card">
		<div class="card-body">
			<div class="release-sheet-item-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Tasks', 'tasks', 'Task', $model, null, false);
$this->context->addPanel('Previous', 'releases', 'Release-sheet-item', $model, null, false);
$this->context->addPanel('Test Requests', 'testRequests', 'Request', $model, null, false);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
