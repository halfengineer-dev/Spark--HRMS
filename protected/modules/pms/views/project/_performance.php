<?php
use app\base\TBaseDashBox;
use app\base\TDashboard;
use app\models\User;
use app\modules\pms\models\Task;
use yii\bootstrap\Progress;
use yii\helpers\Url;
?>
<div class="card">
	<div class="card-body">
		<div class="row">
			<div class="col-md-8 project-card">
                	<?php

                echo TBaseDashBox::widget([
                    'items' => [

                        [
                            'url' => Url::toRoute([
                                '/pms/task/index'
                            ]),
                            'data' => $model->getTotalTime(),
                            'header' => 'Total Hours (Project Status)'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/index'
                            ]),
                            'data' => $model->getTotalProjectTime(),
                            'header' => 'Total Task Hours'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/index'
                            ]),
                            'data' => $model->getEstimatedHours(),
                            'header' => 'Total Estimated Hours'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/index',
                                'Task[project_id]' => $model->id,
                                'Task[type_id]' => Task::TYPE_ISSUE
                            ]),
                            'data' => $model->getBugsTotalTime(),
                            'header' => 'Total Bug Hours'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/index',
                                'Task[project_id]' => $model->id,
                                'Task[state_id]' => Task::STATE_ASSIGNED
                            ]),
                            'data' => $model->getPendingTaskHours(),
                            'header' => 'Pending Tasks Hours'
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/task/index',
                                'Task[project_id]' => $model->id,
                                'Task[type_id]' => Task::TYPE_ISSUE
                            ]),
                            'data' => $model->getTraineeTotalTime(),
                            'header' => 'Trainee  Hours'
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
	
	
		</div>

			<div class="col-md-4 project-card">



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
</div>
<div class="card">

	<div class="clearfix"></div>
<?php
echo TDashboard::widget([
    'items' => [
        'team' => [
            'label' => 'Recent Efforts',
            'url' => Url::toRoute([
                'project-status/performance',
                'id' => $model->id
            ], true)
        ]
    ]
]);
?>
</div>
