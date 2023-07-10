<?php
use app\base\TBaseDashBox;
use app\base\TDashboard;
use app\models\User;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap\Progress;
use yii\helpers\Url;
?>
<div class="card">
	<div class="card-body">
		<div class="row">
                	<?php
                $total = $model->getMilestonesTotal();
                $paid = $model->getPaidInvoices();
                $pending = $total - $paid;

                echo TBaseDashBox::widget([
                    'items' => [

                        [
                            'url' => '#',
                            'data' => $model->getTotalTime(),
                            'header' => 'Total Hours (Project Status)'
                        ],
                        [
                            'url' => '#',
                            'data' => $model->getTotalProjectTime(),
                            'header' => 'Total Task Hours'
                        ],
                        [
                            'url' => '#',
                            'data' => $model->getEstimatedHours(),
                            'header' => 'Total Estimated Hours'
                        ],
                        [
                            'url' => '#',
                            'data' => $model->getBugsTotalTime(),
                            'header' => 'Total Bug Hours'
                        ],
                        [
                            'url' => '#',
                            'data' => $model->getPendingTaskHours(),
                            'header' => 'Pending Tasks Hours'
                        ],
                        [
                            'url' => '#',
                            'data' => $model->getTraineeTotalTime(),
                            'header' => 'Trainee  Hours'
                        ],
                        [
                            'url' => '#',
                            'data' => $model->getTotalUnbilledHours(),
                            'header' => 'Unbilled  Hours'
                        ],
                        [
                            'url' => '#',

                            'data' => $model->getLastPaymentDate() ? $model->getLastPaymentDate()->amount : '',

                            'header' => 'Last Payment',
                            'visible' => $model->track_budget && User::hasRankGreaterThan(9000)
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/milestone/index'
                            ]),

                            'data' => $total . ' USD',
                            'header' => 'Total',
                            'visible' => $model->track_budget && User::hasRankGreaterThan(9000)
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/invoice/index'
                            ]),

                            'data' => $pending . ' USD',
                            'header' => 'Pending',
                            'visible' => $model->track_budget && User::hasRankGreaterThan(9000)
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/invoice/index'
                            ]),

                            'data' => $model->getPendingInvoices() . ' USD',
                            'header' => 'Expected',
                            'visible' => $model->track_budget && User::hasRankGreaterThan(9000)
                        ],
                        [
                            'url' => Url::toRoute([
                                '/pms/invoice/index'
                            ]),

                            'data' => $paid . ' USD',
                            'header' => 'Paid',
                            'visible' => $model->track_budget && User::hasRankGreaterThan(9000)
                        ]
                    ]
                ]);
                ?>
	
		</div>
		<div class="row">
			<div class="col-md-6">



				<label class="mt-20">Progress (<?php echo $model->progress_id; ?>)</label>
					
                	 <?php
                echo Progress::widget([
                    'percent' => $model->progress_id,
                    'barOptions' => [
                        'class' => $model->getProgressContext()
                    ]
                ]);
                ?>
                </div>
			<div class="col-md-6">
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

<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasRankGreaterThan(10000)
]);
?> 	
</div>
<div class="card">

	<div class="clearfix"></div>
<?php
echo TDashboard::widget([
    'items' => [
        'team' => [
            'label' => 'Recent Efforts',
            'url' => Url::toRoute([
                'report/effort',
                'id' => $model->id
            ])
        ],
        'status' => [
            'label' => 'Team Status',
            'url' => Url::toRoute([
                'report/status',
                'id' => $model->id
            ])
        ],
        'bugs' => [
            'label' => 'Bugs',
            'url' => Url::toRoute([
                'report/bugs',
                'id' => $model->id
            ])
        ]
    ]
]);
?>
</div>
