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
use app\modules\attendance\models\LeaveRequest;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use yii\helpers\Url;
use yii\jui\Tabs;
use yii\bootstrap4\Accordion;
use app\base\TDashboard;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
    <div class="panel">
        <div class="panel-body pb-0">
            
      
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/pms/task/my'
            ]),

            'data' => Task::getMy()->count(),
            'header' => "Pending Tasks"
        ],
        [
            'url' => Url::toRoute([
                '/pms/project/my'
            ]),

            'data' => Project::getMy()->count(),
            'header' => "Projects"
        ],
        [
            'url' => Url::toRoute([
                '/helpdesk/ticket/my'
            ]),

            'data' => Ticket::getMy()->count(),
            'header' => "Tickets"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/leave-request'
            ]),

            'data' => LeaveRequest::getMy()->count(),
            'header' => "Leave Requests"
        ]
    ]
]);

?>
  </div>
    </div>

	<div class="panel">

		<div class="panel-body">
			Welcome <strong>
				<?php echo Yii::$app->user->identity->full_name; ?>
							</strong>

		</div>
	</div>


	<div class="clearfix"></div>
<?php
echo TDashboard::widget([
    'items' => $items
]);
?>
</div>
