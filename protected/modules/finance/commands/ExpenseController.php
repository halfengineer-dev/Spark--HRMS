<?php
namespace app\modules\finance\commands;

use app\components\TConsoleController;
use app\modules\finance\models\Expense;

class ExpenseController extends TConsoleController
{

    /**
     * Adds the expense for recurring type payment
     *
     * @param string $dateMonth
     */
    public function actionRecurring($dateMonth = null)
    {
        self::log('Checking recurring expenses');
        $query = Expense::find()->where([
            'recurring_type_id' => EXPENSE::RECURRING_TYPE_MONTHLY,
            'day' => ($dateMonth) ? $dateMonth : date('Y-m-d', strtotime('-1 months'))
        ]);
        self::log('Recurring expenses found: ' . $query->count());
        foreach ($query->each() as $expense) {
            self::log('Processing: ' . $expense->id);
            $model = new Expense();
            $model->title = $expense->title;
            $model->currency_id = $expense->currency_id;
            $model->amount = $expense->amount;
            $model->day = date('y-m-d');
            $model->due_date = date('Y-m-d', strtotime('+1 months', strtotime($expense->due_date)));
            $model->check_id = $expense->check_id;
            // $model->bill_file = $expense->bill_file;
            // $model->check_file = $expense->check_file;
            $model->check_no = $expense->check_no;
            $model->vendor_id = $expense->vendor_id;
            $model->recurring_type_id = $expense->recurring_type_id;
            $model->type_id = $expense->type_id;
            $model->state_id = Expense::STATE_UNPAID;
            $model->description = $expense->description;
            $model->company_id = $expense->company_id;
            // $model->created_by_id = $expense->created_by_id;
            if (! $model->save()) {
                self::log($model->getErrors());
            } else {
                self::log('Expense added: ' . $model->id);
                $model->updateHistory('Added by recurring type');
            }
        }
    }
}