<?php
namespace app\modules\report\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\helpdesk\models\Permission;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;

class TimerController extends TConsoleController
{

    public function actionSummary()
    {
        self::log(__FUNCTION__ . ' Send Summary  of ticket ,request , premission,task');
        $date = date('Y-m-d', strtotime('-1 day'));
        $models = [
            'app\modules\pms\models\Task' => [
                'state_id' => [
                    Task::STATE_UNDERREVIEW,
                    Ticket::STATE_FIXED
                ]
            ],
            'app\modules\qa\models\Request' => [
                'state_id' => [
                    Request::STATE_COMPLETED,
                    Request::STATE_CLOSED
                ]
            ],
            'app\modules\helpdesk\models\Permission' => [
                'state_id' => [
                    Permission::STATE_FIXED,
                    Permission::STATE_UNDERREVIEW
                ]
            ],
            'app\modules\helpdesk\models\Ticket' => [
                'state_id' => [
                    Ticket::STATE_FIXED,
                    Ticket::STATE_UNDERREVIEW
                ]
            ]
        ];

        $data = [];
        foreach ($models as $modelClass => $conditions) {

            $query = $modelClass::find()->alias('t')
                ->joinWith('feeds as f')
                ->andState($conditions['state_id'])
                ->andWhere([
                'DATE(f.created_on)' => $date
            ]);

            $data[$modelClass::label(2)]['count'] = $query->count();
            $data[$modelClass::label(2)]['actual_time'] = \Yii::$app->formatter->asHours($query->sum('actual_time'));
        }

        $html = TEmailTemplateHelper::renderFile('@app/modules/report/template/summary.php', [
            'data' => $data
        ]);
        $toEmails = [
            'pc@toxsltech.com',
           // 'qa@toxsltech.com',
            'shiv@toxsltech.com'
        ];
        $sub = '[Report]' . " Daily Summary ";

        foreach ($toEmails as $to) {
            EmailQueue::add([
                'to' => $to,
                'subject' => $sub,
                'html' => $html
            ]);
        }
    }
}