<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance;

use app\components\TController;
use app\components\TModule;
use app\modules\finance\models\BankSummary;
use app\modules\finance\models\Cheque;
use app\modules\finance\models\ChequeTemplate;
use app\modules\finance\models\ExpenseType;
use app\modules\finance\models\Expense;
use app\modules\finance\models\Income;
use app\modules\finance\models\IncomeType;
use app\modules\finance\models\Projection;
use app\modules\finance\models\Vendor;
use app\modules\finance\models\VendorType;

/**
 * finance module definition class
 */
class Module extends TModule
{

    const NAME = 'finance';

    public $controllerNamespace = 'app\modules\finance\controllers';

    // public $defaultRoute = 'finance';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Finances'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//finance', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Projections'), '//finance/projection', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Income'), '//finance/income', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Expense'), '//finance/expense', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Currencies'), '//finance/currency', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [ // 'finance/<id:\d+>/<title>' => 'finance/post/view',
                  // 'finance/post/<id:\d+>/<file>' => 'finance/post/image',
                  // 'finance/category/<id:\d+>/<title>' => 'finance/category/type'
        ];
    }

    public static function transfer($from_user_id, $to_user_id = null)
    {
        $data = [];
        
        //// Get Created Bank Summary
        $bankSummary = BankSummary::find()->where([
            'created_by_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($bankSummary->each() as $summary) {
                $summary->created_by_id = $to_user_id;
                $summary->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        $data['BankSummary'] = $bankSummary->count();

        //// Get Created Cheques
        $cheques = Cheque::find()->where([
            'created_by_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($cheques->each() as $cheque) {
                $cheque->created_by_id = $to_user_id;
                $cheque->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        $data['Cheque'] = $cheques->count();
        
        //// Get Created Cheque
        $chequeTemplate = ChequeTemplate::find()->where([
            'created_by_id' => $from_user_id
        ]);
        if ($to_user_id != null) {
            foreach ($chequeTemplate->each() as $template) {
                $template->created_by_id = $to_user_id;
                $template->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        $data['Cheque Template'] = $chequeTemplate->count();
        
        ////get Expense Type Created
        $expenseType = ExpenseType::find()->where([
            'created_by_id' => $from_user_id
        ]);
        if ($to_user_id != null) {
            foreach ($expenseType->each() as $type) {
                $type->created_by_id = $to_user_id;
                $type->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        
        $data['Expense Type'] = $expenseType->count();
        
        //// get expense Created
        $expense = Expense::find()->where([
            'created_by_id' => $from_user_id
        ]);
        if ($to_user_id != null) {
            foreach ($expense->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        $data['Expense'] = $expense->count();
        
        
        //// get Income Created
        $income = Income::find()->where([
            'created_by_id' => $from_user_id
        ]);
        
        if ($to_user_id != null) {
            foreach ($income->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        
        $data['Income'] = $income->count();
        
        
        //// get Income Type Created
        $incomeType = IncomeType::find()->where([
            'created_by_id' => $from_user_id
        ]);
        
        if ($to_user_id != null) {
            foreach ($incomeType->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        
        $data['Income Type'] = $incomeType->count();
        
        
        //// get Projection Created
        $projection = Projection::find()->where([
            'created_by_id' => $from_user_id
        ]);
        
        if ($to_user_id != null) {
            foreach ($projection->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        
        $data['Projection'] = $projection->count();
        
        //// get Vendor Created
        $vendor = Vendor::find()->where([
            'created_by_id' => $from_user_id
        ]);
        
        if ($to_user_id != null) {
            foreach ($vendor->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        
        $data['Vendor'] = $vendor->count();
        
        
        //// get Vendor Type Created
        $vendorType = VendorType::find()->where([
            'created_by_id' => $from_user_id
        ]);
        
        if ($to_user_id != null) {
            foreach ($vendorType->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        
        $data['Vendor Type'] = $vendorType->count();
        
        
        
        return $data;
    }
}
