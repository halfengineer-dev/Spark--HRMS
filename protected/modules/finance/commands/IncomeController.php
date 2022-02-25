<?php
namespace app\modules\finance\commands;

use app\components\TConsoleController;
use app\modules\finance\models\Income;
use app\modules\company\models\Company;

class IncomeController extends TConsoleController
{

    /**
     * Update income for yesterday
     *
     * @param string $date
     */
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

    /**
     * Update for full month
     *
     * @param string $dateMonth
     *            2022-02
     */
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