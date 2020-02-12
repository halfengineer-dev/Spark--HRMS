<?php
namespace app\modules\qa\commands;

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\qa\models\Request;
use app\components\TConsoleController;
use app\modules\qa\models\Issue;

class RequestController extends TConsoleController
{

    const MAX_ATTEMPTS = 5;

    /**
     * Report on request completed today
     */
    public function actionReport()
    {
        self::log(__FUNCTION__ . ' Send QA Report');
        $date = date('Y-m-d', strtotime('-1 day'));
        self::log('Report on request :' . $date);

        $query = Request::find()->where([
            'DATE(update_time)' => $date
        ])->orderBy('state_id asc');

        $message = TEmailTemplateHelper::renderFile('@app/modules/qa/template/report.php', [
            'query' => $query
        ]);

        $subject = '[Report] Test Requests :' . ' [ ' . $date . ' ]';

        $to_mails = 'pc@toxsltech.com';

        EmailQueue::add([
            'to' => $to_mails,
            'subject' => $subject,
            'html' => $message
        ], true);
    }

    /**
     * Report on request completed today
     */
    public function actionRevert()
    {
        $query = Issue::find()->active();

        foreach ($query->each() as $issue) {
            if ($issue->testRequest->state_id == Request::STATE_COMPLETED) {
                $issue->testRequest->state_id = Request::STATE_INREVIEW;
                $issue->testRequest->save();
            }
        }
    }
}

