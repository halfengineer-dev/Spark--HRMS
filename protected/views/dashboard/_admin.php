<?php
use app\base\TBaseDashBox;
use app\models\EmailQueue;
use app\modules\logger\models\Log;
use yii\helpers\Url;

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
        ]
    ]
]);

?>