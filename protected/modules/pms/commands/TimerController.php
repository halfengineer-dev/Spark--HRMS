<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\pms\models\Invoice;
use app\models\User;

class TimerController extends TConsoleController
{

    public function actionSummary()
    {
        self::log(__FUNCTION__ . ' Sending Invoice Summary');
        $date = date('Y-m-d', strtotime('-1 day'));

        $query = Invoice::find()->alias('t')
            ->
        // ->joinWith('feeds as f')
        andState(Invoice::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date
        ]);

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/daily-report.php', [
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
}