<?php
use app\base\TBaseDashBox;
use app\models\Feed;
use app\models\User;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap\Progress;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;
?>
<div class="panel">
	<div class="panel-body">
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
        'dataProvider' => Feed::getRecentFeeds($model->id, true),
        'layout' => "{summary}\n\n{items}",
        'itemView' => '//feed/_list'
    ]);
    // Pjax::end();
    ?>	
				</ul>
			</div>
			<br /> <span><?=Html::a('Show More ... ', Url::toRoute(['/feed/more','id'=>$model->id]), ['class' => 'btn btn-success']);?></span>

		</div>

		<div class="col-md-6 project-card">
                	<?php

                echo TBaseDashBox::widget([
                    'items' => [
                        [
                            'url' => $model->getUrl('tasks'),
                            'data' => $model->getTasks()->count(),
                            'header' => 'Total Tasks'
                        ],
                        [
                            'url' => $model->getUrl('tasks'),
                            'data' => $model->getPendingTasks(),
                            'header' => 'Pending Tasks'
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
                            'data' => $model->getPendingProjectStatuses(),
                            'header' => 'Pending Status'
                        ],
                        // [
                        // 'url' => Url::toRoute([
                        // '/qa/request/index',
                        // 'id' => $model->id
                        // ]),
                        // 'data' => $model->getTestRequests()->count(),
                        // 'header' => 'Test-Request'
                        // ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/index'
                            ]),
                            'data' => $model->getTotalTime(),
                            'header' => 'Total Hours'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/timer/index'
                            ]),
                            'data' => $model->getBugsTotalTime(),
                            'header' => 'Total Bug Hours'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/milestone/index'
                            ]),

                            'data' => $model->getMilestonesTotal() . ' USD',
                            'header' => 'Total',
                            'visible' => User::hasRankGreaterThan(9000)
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/invoice/index'
                            ]),

                            'data' => $model->getPaidInvoices() . ' USD',
                            'header' => 'Paid',
                            'visible' => User::hasRankGreaterThan(9000)
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/invoice/index'
                            ]),

                            'data' => $model->getPendingInvoices() . ' USD',
                            'header' => 'Expected',
                            'visible' => User::hasRankGreaterThan(9000)
                        ]
                    ]
                ]);
                ?>
	
					<label class="mt-20">Progress (<?php echo $model->progress_id; ?>)</label>
					
                	 <?php
                echo Progress::widget([
                    'percent' => $model->progress_id,
                    'barOptions' => [
                        'class' => $model->getProgressContext()
                    ]
                ]);
                ?>

					<label class="mt-20">Performance (<?php echo $model->performance; ?>)</label>
			<div class="w3-light-grey">
                    	 <?php
                    echo Progress::widget([
                        'percent' => $model->performance,
                        'barOptions' => [
                            'class' => $model->getContext()
                        ]
                    ]);
                    ?>
    				</div>
		</div>
	</div>
</div>
<div class="panel">

	
	<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasRole("Manager")
]);
?> 	
</div>
