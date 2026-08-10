<?php

use app\base\TBaseDashBox;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
$query = $user->getProjectsManagedActive();

if ($query->count() > 0) {
    echo TBaseDashBox::widget([
        'items' => [
            [
                'url' => Url::toRoute([
                    '/pms/project/managed'
                ]),
                'color' => 'green',
                'data' => $query->count(),
                'header' => "Managed Project"
            ],
            [
                'url' => Url::toRoute([
                    '/pms/project-status/team-status'
                ]),
                'color' => 'orange',
                'data' => $user->getTeamPendingProjectStatus() ? $user->getTeamPendingProjectStatus()->count() : 0,
                'header' => "Pending Status"
            ],
            [
                'url' => Url::toRoute([
                    '/pms/task/team-tasks'
                ]),
                'color' => 'red',
                'data' => Task::find()->where([
                    'in',
                    'state_id',
                    [
                        Task::STATE_INPROGRESS,
                        Task::STATE_NEW,
                        Task::STATE_ASSIGNED
                    ]
                ])
                    ->andWhere([
                        'in',
                        'project_id',
                        $query->select('id')
                    ])
                    ->count(),
                'header' => "Pending Tasks"
            ],
            [
                'url' => Url::toRoute([
                    '/qa/request/team-request'
                ]),
                'color' => 'bg-primary',
                'data' => Request::find()->where([
                    'in',
                    'state_id',
                    [
                        Request::STATE_INPROGRESS,
                        Request::STATE_ASSIGNED
                    ]
                ])
                    ->andWhere([
                        'in',
                        'project_id',
                        $query->select('id')
                    ])
                    ->count(),
                'header' => "Pending Test-Requests"
            ]
        ]
    ]);
}
