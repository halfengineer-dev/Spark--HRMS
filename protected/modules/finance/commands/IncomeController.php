<?php
namespace app\modules\finance\commands;

use app\components\TConsoleController;
use app\modules\finance\models\Income;
use app\modules\pms\models\Invoice;

class IncomeController extends TConsoleController
{

    public function actionUpdate($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log('Invoice Summary for :' . $date);
        Income::totalOnDate($date);
    }

    public function actionMonth($dateMonth = null)
    {
        if ($dateMonth == null) {
            $dateMonth = date('Y-m-01', strtotime('-1 day'));
        }
        $dateTimeMonth = new \DateTime($dateMonth);

        for ($i = 0; $i <= 31; $i ++) {
            $dateTimeMonth->modify('+1 day');
            $date = $dateTimeMonth->format('Y-m-d');
            self::log('Invoice Summary for :' . $date);
            Income::totalOnDate($date);
        }
    }
}