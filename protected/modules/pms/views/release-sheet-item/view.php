<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ReleaseSheetItem */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Release Items'),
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
            /*'description:html',*/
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
                    'attribute' => 'type_id',
                    'value' => $model->getType()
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
                    'value' => $model->getReleaseTestRequests()->count()
                ],
                [
                    'label' => 'Work Done (Hr)',
                    'value' => $model->getReleaseTime()
                ],
                [
                    'label' => 'Merge Count',
                    'value' => $model->getMergeCount()
                ],
                'comment:html',
                'release_date:date',
                [
                    'attribute' => 'client_date',
                    'format' => 'date',
                    'value' => $model->client_date,
                    'visible' => User::hasRankGreaterThan(9000)
                ],
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <?php  echo $model->description;?>
         <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="release-sheet-item-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Tasks', 'projectTasksQuery', 'Task', $model, null, false);
            $this->context->addPanel('Previous', 'releases', 'Release-sheet-item', $model, null, false);
            $this->context->addPanel('Test Requests', 'releaseTestRequests', 'Request', $model, null, false);
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>