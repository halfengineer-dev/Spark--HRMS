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
        $date = date('Y-m-d');
        self::log('Report on request :' . $date);

        $query = Request::find()->where([
            'DATE(update_time)' => $date
        ])->andWhere([
            'NOT IN',
            'state_id',
            [
                Request::STATE_COMPLETED,
                Request::STATE_INREVIEW,
                Request::STATE_CLOSED
            ]
        ]);

        $queryCompleted = Request::find()->where([
            'DATE(update_time)' => $date
        ]);

        $queryCompleted->andWhere([
            'in',
            'state_id',
            [
                Request::STATE_COMPLETED,
                Request::STATE_INREVIEW
            ]
        ]);
        
        if (($query->count() > 0) || ($queryCompleted->count() > 0)) {
            $message = TEmailTemplateHelper::renderFile('@app/modules/qa/template/report.php', [
                'query' => $query,
                'queryCompleted' => $queryCompleted
            ]);
            $subject = '[Report] Test Requests :' . ' [ ' . $date . ' ]';

            $to_mails = 'pc@toxsltech.com';

            EmailQueue::add([
                'to' => $to_mails,
                'subject' => $subject,
                'html' => $message
            ], true);
        }
    }

    /**
     * Revert the issues to in-review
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

    public function actionCorrection()
    {
        $query = Request::find()->where([
            'not in',
            'state_id',
            [
                Request::STATE_CLOSED,
                Request::STATE_COMPLETED
            ]
        ])->andWhere([
            'is',
            'planned_start_date',
            null
        ]);

        self::log('count() :' . $query->count());
        foreach ($query->each() as $request) {
            $request->planned_start_date = $request->start_date;
            $request->planned_end_date = $request->end_date;
            if ($request->save(false)) {
                self::log('Update  Task  Start date ' . $request->id);
            }
        }
    }

    /**
     * cleanup timers
     */
    public function actionCleanup()
    {
        Request::cleanupTimers();
        Request::cleanupOldFiles();
    }
}

