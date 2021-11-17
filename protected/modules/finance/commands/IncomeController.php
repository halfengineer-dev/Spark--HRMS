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

        $query = Invoice::find()->alias('t')
            ->andState(Invoice::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date
        ]);

        $amount = Invoice::getTotalAmount($query);

        if ($amount) {
            $model = new Income();
            $model->title = $date;
            $model->currency_id = 1;
            $model->amount = $amount;
            $model->day = $date;
            $model->type_id = 1;
            $model->state_id = 0;
            $model->description = '';
            foreach ($query->each() as $invoice) {
                $model->description .= $invoice . "<br>\n";
            }
            $model->company_id = 1;
            $model->save();
        }
    }
}