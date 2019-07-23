<?php
/**
*
*@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
*@author     : Shiv Charan Panjeta < shiv@toxsl.com >
*
* All Rights Reserved.
* Proprietary and confidential :  All information contained herein is, and remains
* the property of ToXSL Technologies Pvt. Ltd. and its partners.
* Unauthorized copying of this file, via any medium is strictly prohibited.
*/
use app\base\TBaseDashBox;
use app\components\notice\Notices;
use app\models\Feed;
use app\modules\asset\models\Device;
use app\modules\attendance\models\LeaveRequest;
use app\modules\helpdesk\models\Ticket;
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
                '/asset/device/index'
            ]),

            'data' => Device::findActive()->count(),
            'header' => "Assets"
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

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Recent Activities',
                'content' => $this->render('feeds.php', [
                    'dataProvider' => Feed::getRecentFeeds()
                ])
            ],
            [
                'label' => 'Tickets',
                'content' => $this->render('@app/modules/helpdesk/views/ticket/_grid.php', [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Assets',
                'content' => $this->render('@app/modules/asset/views/device/_grid.php', [
                    'dataProvider' => $dataProviderAsset,
                    'searchModel' => $searchModelAsset
                ])
            ]
        ]
    ]);
    ?>
    
			</div>
		</div>
	</div>

</div>
