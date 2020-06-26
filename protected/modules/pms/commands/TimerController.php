<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\pms\models\Invoice;
use app\models\User;
use app\modules\pms\models\Milestone;

class TimerController extends TConsoleController
{

    public function actionSummary()
    {
        self::log(' Sending Invoice Summary');
        $date = date('Y-m-d', strtotime('-1 day'));

        $query = Invoice::find()->alias('t')
            ->andState(Invoice::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date
        ]);

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/daily-invoices.php', [
            'query' => $query
        ]);
        $managersQuery = User::getUsersByRank(10000);
        $sub = '[Report]' . "Invoice Summary" . ' [ ' . $date . ' ]';
        foreach ($managersQuery->each() as $manager) {
            EmailQueue::add([
                'to' => $manager->email,
                'subject' => $sub,
                'html' => $html
            ], false);
        }
    }

    public function actionMilestones()
    {
        self::log('Sending Milestones Summary');
        $date = date('Y-m-d', strtotime('-1 day'));

        $query = Milestone::find()->alias('t')->andWhere([
            'DATE(t.actual_end_date)' => $date
        ]);

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/daily-milestones.php', [
            'query' => $query
        ]);
        $managersQuery = User::getUsersByRank(10000);
        $sub = '[Report]' . "Milestones Summary" . ' [ ' . $date . ' ]';
        foreach ($managersQuery->each() as $manager) {
            EmailQueue::add([
                'to' => $manager->email,
                'subject' => $sub,
                'html' => $html
            ], false);
        }
    }
}