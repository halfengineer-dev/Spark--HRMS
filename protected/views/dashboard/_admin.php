<?php
use app\base\TBaseDashBox;
use app\models\EmailQueue;
use app\modules\logger\models\Log;
use yii\helpers\Url;
use app\modules\attendance\models\Record;
use app\modules\pms\models\Timer;

echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/smtp/email-queue'
            ]),

            'data' => EmailQueue::findActive(0)->count(),
            'header' => "Pending Emails"
        ],
        [
            'url' => Url::toRoute([
                '/logger/log'
            ]),

            'data' => Log::find()->count(),
            'header' => "Logs"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/record/index',
                'Record[state_id]' => Record::STATE_PRESENT,
                'Record[day]' => date('Y-m-d')
            ]),

            'data' => Record::getPresentInOffice()->count(),
            'header' => "Present Users"
        ],
        [
            'url' => Url::toRoute([
                '/pms/timer/index',
                'Timer[state_id]' => Timer::STATE_START,
                'Timer[created_on]' => date('Y-m-d')
            ]),

            'data' => Timer::find()->where([
                'state_id' => Timer::STATE_START
            ])->count(),
            'header' => "Working Users"
        ]
    ]
]);

?>