<?php
use app\base\TBaseDashBox;
use app\components\TProgress;
use app\models\User;
use app\modules\pms\models\Task;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use app\modules\videocall\widgets\VideoCall;
use app\modules\videocall\models\Session;
?>
<div class="card">
	<div class="card-body">


		<div class="row">




			<div class="col-md-6 project-card">
                	<?php

                echo TBaseDashBox::widget([
                    'items' => [
                        [
                            'url' => $model->getUrl('tasks'),
                            'data' => $model->getPendingTasks(),
                            'header' => 'Pending Tasks'
                        ],
                        [
                            'url' => $model->getUrl('tasks'),
                            'data' => $model->getPendingTaskHours(),
                            'header' => 'Pending Hours'
                        ],
                        [
                            'url' => $model->getUrl('tasks'),
                            'data' => $model->getPendingTasks(Task::TYPE_ISSUE),
                            'header' => 'Pending Issues'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/project',
                                'id' => $model->id,
                                'Task[state_id]' => 3
                            ]),
                            'data' => $model->getUnderReview()->count(),
                            'header' => 'In-Review Tasks'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/project-status/project',
                                'id' => $model->id,
                                'ProjectStatus[state_id]' => 1
                            ]),
                            'data' => $model->getPendingProjectStatuses()->count(),
                            'header' => 'Pending Status'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/qa/request/index',
                                'id' => $model->id
                            ]),
                            'data' => $model->getTestRequests()->count(),
                            'header' => 'Test-Request'
                        ]
                    ]
                ]);
                ?>
	
					<label class="mt-20">Progress (<?php echo $model->progress; ?>)</label>
					
                	 <?php
                echo TProgress::widget([
                    'percent' => $model->progress
                ]);
                ?>

					<label class="mt-20">Performance (<?php echo $model->performance; ?>)</label>
				<div class="w3-light-grey">
                    	 <?php
                    echo TProgress::widget([
                        'percent' => $model->performance
                    ]);
                    ?>
    				</div>
			</div>
			<div class="col-md-6">
				<div class="row">
					<div class="col-md-12 text-right"><?php
    $class_name = 'app\modules\videocall\widgets\VideoCall';
    if (class_exists($class_name) && (User::hasRankGreaterThan(9000))) {

        echo VideoCall::widget([
            'model' => $model,
            'type' => Session::TYPE_PROJECT
        ]);
    }
    ?></div>
				</div>
			 
		 <?php
echo \app\components\TDetailView::widget([
    'id' => 'project-detail-view',
    'model' => $model,
    'attributes' => [
        'id',
        // 'title',

        [
            'attribute' => 'type_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('type_id')
        ],

        'planned_start_date:date',
        'planned_end_date:date',
        'actual_start_date:date',
        'actual_end_date:date',
        [
            'attribute' => 'company_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('company_id')
        ],
        [
            'attribute' => 'manager_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('manager_id')
        ],
        [
            'attribute' => 'client_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('client_id', true) . (($model->client) ? $model->client->getRatingBadge() : ''),
            'visible' => User::hasRankGreaterThan(9000)
        ],
        [
            'attribute' => 'phone',
            'format' => 'clickToCall',
            'value' => $model->client->phone,
            'visible' => User::hasRankGreaterThan(9000)
        ],
            
            /* 'description:html', */
            
        'is_public:boolean',
        [
            'attribute' => 'platforms',
            'format' => 'raw',
            'value' => $model->getProjectPlatformsList()
        ],

        [
            'attribute' => 'priority_id',
            'format' => 'raw',
            'value' => $model->getPriorityBadge()
        ],
        'git_enabled:boolean',
        'time_tracker_required:boolean',
        'is_archived:boolean',
        [
            'attribute' => 'skills',
            'format' => 'raw',
            'value' => $model->getskills()
        ],
        // 'progress_id',
        // 'avg_rate',
        // 'total_time:datetime',
        // 'lead_id',
        // 'old_project_id',

        'created_on:datetime',
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('created_by_id')
        ]
    ]
])?>
		</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="card-header">
					<h4>Conclusion</h4>
				</div>
				<div class="card-body">
                    <?php echo $model->conclusion; ?>
                </div>

				<hr />
				<div class="card-header">
					<h4>Description</h4>
				</div>
				<div class="card-body">
                    <?php echo $model->description; ?> 
                </div>

			</div>
			<div class="col-md-6 admin-comments">
				<div class="activity-table">
					<ul class="list-group">
					<?php
    /*
     * Pjax::begin([
     * 'id' => 'feed-list-view-project',
     * 'enablePushState' => false,
     * 'enableReplaceState' => false
     * ]);
     */
    echo ListView::widget([
        'dataProvider' => $model->getRecentFeeds(5),
        'layout' => "{summary}\n\n{items}",
        'itemView' => '//feed/_list'
    ]);
    // Pjax::end();
    ?>	
				</ul>
				</div>
				<br /> <span><?=Html::a('Show More ... ', Url::toRoute(['/feed/project','id'=>$model->id]), ['class' => 'btn btn-success']);?></span>

			</div>
		</div>
	</div>
</div>

<div class="card">

<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasRankGreaterThan(9000)
]);
?> 	
</div>
