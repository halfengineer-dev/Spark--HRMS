<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="project-status-view">
            <?php echo  BasePageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>


	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'project-status-detail-view',
        'model' => $model,
        'columns' => 2,
        'attributes' => [
            'id',
            // 'date:date',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'workTime',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],

            [
                'attribute' => 'rate',
                'format' => 'raw',
                'value' => $model->rate,
                'visible' => User::isAdmin()
            ],

            'created_on:datetime',
            'updated_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>
	</div>
	<div class="card">

		<div class="card-header">
			<h4 class="my-0">Work Done</h4>
		</div>
		<div class="card-body">
			<p>
                        <?php
                        echo TRichTextEditor::process($model->work_done);
                        ?>
                </p>
		</div>

	</div>
            
<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
    // 'visible' => Yii::$app->user->identity->hasRole('Manager')
]);
?>

<div class="card">
		<div class="card-body">
			<div class="project-status-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Previous', 'previousAll', 'ProjectStatus', $model, null, false);
if (isset($model->project->git_enabled) && $model->project->git_enabled) {
    $this->context->addPanel('GitMerges', 'gitMerges', 'Merge', $model);
    $this->context->addPanel('GitCommits', 'gitCommits', 'Commit', $model);
    $this->context->addPanel('GitEvents', 'gitEvents', 'Event', $model);
}
$this->context->addPanel('DependsOn', 'pendingApproval', 'ProjectStatus', $model, null, false);
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
                </div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
