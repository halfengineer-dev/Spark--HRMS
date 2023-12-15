<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use app\modules\pms\widgets\Release;
use app\modules\pms\widgets\TimerWidget;
use app\modules\tails\models\Request;
use app\modules\tails\widgets\TailsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use app\models\User;
use app\modules\pms\widgets\Hold;
use app\models\Feed;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="task-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
			
		

		</div>
	</div>
	<?php echo Release::widget(['project'=>$model->project]);?>
	<?php echo Hold::widget(['project'=>$model->project]);?>
	<?php if(!empty($message)){?>
	<div class="alert alert-warning"
		style="text-align: center; color: red;">
		<h5><?= $message ?></h5>
	</div>

			<?php }?>
			
	<div class="row">
		<div class="col-md-7">

			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
				<?php
    if ($model->conclusion != null) {
        ?>		<div class="card-header">
								<h4>Conclusion :</h4>
							</div>
							<div class="card-body">
								<p><?php echo HtmlPurifier::process($model->conclusion); ?> </p>
							</div>

							<hr />
						<?php }?>
<?php

echo \app\components\TDetailView::widget([
    'id' => 'task-detail-view',
    'model' => $model,
    'attributes' => [
        'id',
        [
            'attribute' => 'project_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('project_id', true)
        ],
        [
            'attribute' => 'type_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('type_id')
        ],

        [
            'attribute' => 'platform_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('platform_id')
        ],
        'planned_start_date:date',
        'planned_end_date:date',
        'start_date:datetime',
        'end_date:datetime',
        'estimatedTime',
        'git_commit_required:boolean',
        [
            'attribute' => 'actual_time',
            'format' => 'raw',
            'value' => TimerWidget::widget([
                'model' => $model
            ])
        ],
        [
            'attribute' => 'milestone_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('milestone_id', true)
        ],
        [
            'attribute' => 'priority_id',
            'format' => 'raw',
            'value' => $model->getPriority('priority_id')
        ],
        [
            'attribute' => 'assign_to_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('assign_to_id', true)
        ],
        [
            'attribute' => 'responsible_user_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('responsible_user_id', true)
        ],
        'created_on:datetime',
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('created_by_id')
        ],
        [
            'attribute' => 'test_request_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('test_request_id', true)
        ],
        'duplicate_id'
        // 'conclusion',
    ]
])?>
</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-header">

								<h4>Description :</h4>
							</div>
							<div class="card-body">
								<p> <?php  echo HtmlPurifier::process($model->description);?></p>
							</div>
						</div>
					</div>

				</div>'options'=>[
                           'class'=>'row'
                        ]

			</div>
		</div>
		<div class="col-md-5">
			<div class="card">
				<div class="card-body">
				<?php

    $class_name = 'app\modules\tails\widgets\TailsWidget';
    if (class_exists($class_name)) {
        ?>
						<div class="col-md-12">
				
				<?=TailsWidget::widget(['type' => $model->platform ,'model' => $model,'visible' => User::hasRankGreaterThan(1000)])?>
				
				       </div>
					<?php }?>
			</div>
			</div>
		</div>
	</div>
	<div class="card">
		<div class="card-body">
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
			<div class="task-panel">
<?php
$this->context->startPanel();
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
if (User::isAdmin() || User::hasRankGreaterThan(9000)) {
    $this->context->addPanel('Similar', 'similarTasks', 'Task', $model, null, false);
}
// $this->context->addPanel('TaskLinks', 'taskLinks', 'TaskLink', $model /* ,null,true */);
if (isset($model->project->git_enabled) && $model->project->git_enabled) {
    $this->context->addPanel('Commits', 'commits', 'Commit', $model /* ,null,true */);
}
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>

