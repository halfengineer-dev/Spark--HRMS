<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\pms\models\Invoice;

class TimerController extends TConsoleController
{

    public function actionSummary()
    {
        
        self::log( __FUNCTION__. ' Sending Invoice Summary');
        $date = date('Y-m-d', strtotime('-1 day'));

        $query = Invoice::find()->alias('t')
            ->
        // ->joinWith('feeds as f')
        andState(Invoice::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date
        ]);

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/daily-report.php',[
            'query' => $query
        ]);
        $to = \Yii::$app->params['pc_email'];
        $sub = '[Report]' . "Invoice Summary" . ' [ ' . $date . ' ]';
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $html
        ], true);
    }
}