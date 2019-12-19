<?php
use app\base\TBaseDashBox;
use app\modules\attendance\models\LeaveRequest;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\models\User;
use yii\helpers\Url;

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
            'header' => "Leave Requests",
            'visible' =>  User::hasRankGreaterThan(500)
       
        ],
        [
            'url' => Url::toRoute([
                '/attendance/leave-request/my'
            ]),
            
            'data' => LeaveRequest::getMy()->count(),
            'header' => "Leave Requests",
            'visible' => User::hasRole('Employee') && ! User::hasRankGreaterThan(500)
        ]
      ]
]);

?>