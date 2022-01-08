<?php
namespace app\modules\finance\commands;

use app\components\TConsoleController;
use app\modules\finance\models\Income;
use app\modules\pms\models\Invoice;
use app\modules\company\models\Company;

class IncomeController extends TConsoleController
{

    public function actionUpdate($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log('Invoice Summary for :' . $date);
        $companyQuery = Company::findActive();
        foreach ($companyQuery->each() as $company) {
            Income::totalOnDate($date, $company->id);
        }
    }

    public function actionMonth($dateMonth = null)
    {
        if ($dateMonth == null) {
            $dateMonth = date('Y-m');
        }
        $dateTimeMonth = new \DateTime($dateMonth);

        for ($i = 0; $i <= 31; $i ++) {
            $date = $dateTimeMonth->format('Y-m-d');
            self::log('Invoice Summary for :' . $date);
            $companyQuery = Company::findActive();
            foreach ($companyQuery->each() as $company) {
                Income::totalOnDate($date, $company->id);
            }

            $dateTimeMonth->modify('+1 day');
        }
    }
}