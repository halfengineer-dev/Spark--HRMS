<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\models\Feed;
use app\models\UserStatus;
use app\modules\attendance\models\LeaveRequest;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\ReleaseSheet;
use app\modules\pms\models\Task;
use yii\helpers\Url;
use yii\jui\Tabs;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<div class="wrapper">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/pms/task/index'
            ]),

            'data' => Task::get,
            'header' => "Pending Tasks"
        ],
        [
            'url' => Url::toRoute([
                '/pms/project/index'
            ]),

            'data' => Project::getMy()->count,
            'header' => "Projects"
        ],
        [
            'url' => Url::toRoute([
                '/helpdesk/ticket'
            ]),

            'data' => Ticket::getOpenTickets()->count(),
            'header' => "Tickets"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/leave-request'
            ]),

            'data' => LeaveRequest::getMy()->getCount(),
            'header' => "Leave Requests"
        ]
    ]
]);

?>

	<div class="card">
		<div class="card-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>

		</div>
	</div>


	<div class="clearfix"></div>

	<div class="card">
		<div class="goal-index card-header">
			<header><?php echo "Panel"?></header>
		</div>
		<div class="card-body">
			<div class="content-section clearfix">
				<?php
//     $this->context->startPanel();

//     $this->context->addPanelUrl('Tasks [' . Task::getMy()->count() . ']', Url::toRoute([
//         '/pms/task/index'
//     ]));

//     $this->context->endPanel();

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Projects',
                'content' => $this->render('@app/modules/pms/views/project/_grid.php', [
                    'dataProvider' => Project::getMy(),
                    'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Leave Applications',
                'content' => $this->render('@app/modules/attendance/views/leave-request/_grid.php', [
                    'dataProvider' => LeaveRequest::getMy(),
                    'searchModel' => $searchModelLeave
                ])
            ],
            [
                'label' => 'Project Status',
                'content' => $this->render('@app/modules/pms/views/project-status/_grid.php', [
                    'dataProvider' => ProjectStatus::getMy(),
                    'searchModel' => $searchModelProjectStatus
                ])
            ],
            [
                'label' => 'User Status',
                'content' => $this->render('@app/views/user-status/_grid.php', [
                    'dataProvider' => UserStatus::getMy(),
                    'searchModel' => $searchModelUserStatus
                ])
            ],
            [
                'label' => 'Todays Release Sheet',
                'content' => $this->render('@app/modules/pms/views/release-sheet/_grid.php', [
                    'dataProvider' => ReleaseSheet::getToday(),
                    'searchModel' => $searchModelProject
                ])
            ],
            [
                'label' => 'Recent Activities',
                'content' => $this->render('feeds.php', [
                    'dataProvider' => Feed::getRecentFeeds()
                ])
            ]
        ]
    ]);
    ?>


	</div>
		</div>
	</div>
</div>