<?php
namespace app\modules\report\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;

class TimerController extends TConsoleController
{

    public function actionSummary()
    {
        self::log(__FUNCTION__ . ' Send Summary  of ticket ,request , premission,task');
        $date = date('Y-m-d', strtotime('-1 day'));

        $data = [];
        $qTask = Task::getTaskSummaryQuery($date, Task::STATE_UNDERREVIEW, 0);
        $ct = $qTask->count();
        $t = floor($qTask->sum('actual_time') / 3600);
        self::log("Tasks Under Review : $ct , Actual Time : $t Hrs ");
        $data['Tasks']['count'] = $ct;
        $data['Tasks']['actual_time'] = $t;

        $qRequest = Request::getRequestSummaryQuery($date, Request::STATE_COMPLETED, 0);
        $cr = $qRequest->count();
        $r = floor($qRequest->sum('actual_time') / 3600);
        self::log("QA Requests Completed : $cr , Actual Time : $r Hrs ");
        $data['QA Requests']['count'] = $cr;
        $data['QA Requests']['actual_time'] = $r;

        $qTicket = Ticket::getTicketSummaryQuery($date, Ticket::STATE_FIXED, 0);
        $ct = $qTicket->count();
        $t = floor($qTicket->sum('actual_time') / 3600);
        $data['Tickets']['count'] = $ct;
        $data['Tickets']['actual_time'] = $t;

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