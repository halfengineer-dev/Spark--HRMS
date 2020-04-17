<?php
namespace app\modules\finance\commands;

use app\modules\company\models\Bank;
use yii\base\Exception;
use app\components\TConsoleController;

class BankController extends TConsoleController
{

    public function actionSyncAll($reset = false)
    {
        self::log(__FUNCTION__ . 'Sync Bank');

        $banksQuery = Bank::find()->active();
        foreach ($banksQuery->each() as $bank)
            try {
                self::log("Sync " . $bank->id);
                $bank->getBankApi();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
    }

    public function actionSyncBank($id)
    {
        self::log(__FUNCTION__ . 'Sync Bank' . $id);
        self::log("Sync ");
        $bank = Bank::findOne($id);

        if ( $bank == null )
        {
            return 0;
        }
        try {
            $bank->getBankApi();
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }
}

