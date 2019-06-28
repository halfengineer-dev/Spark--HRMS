<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\components\notice\Notices;
use app\models\Feed;
use app\modules\attendance\models\LeaveRequest;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheet;
use app\modules\pms\models\Task;
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Url;
use yii\jui\Tabs;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<?=Notices::widget(); ?>
<?=Workflow::widget(); ?>

<div class="wrapper">

<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/pms/task/index'
            ]),

            'data' => Task::getMy()->count(),
            'header' => "Pending Tasks"
        ],
        [
            'url' => Url::toRoute([
                '/pms/project/index'
            ]),

            'data' => Project::findActive()->count(),
            'header' => Project::label(2)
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

            'data' => LeaveRequest::getPendingRequests()->count(),
            'header' => "Leave Requests"
        ]
    ]
]);

?>

	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>

		</div>
	</div>


	<div class="clearfix"></div>

	<div class="panel">
		<div class="goal-index panel-heading">
			<header><?php echo "Developer panel"?></header>
		</div>
		<div class="panel-body">
			<div class="content-section clearfix">
				<?php
    $searchModel = new \app\modules\pms\models\search\Project();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true);

    $searchModelProject = new \app\modules\pms\models\search\ReleaseSheet();
    $dataProviderProject = $searchModelProject->search(Yii::$app->request->queryParams, true);

    // $dataProvider->pagination = false;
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