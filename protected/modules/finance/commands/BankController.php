<?php
namespace app\modules\finance\commands;

use app\modules\company\models\Bank;
use yii\base\Exception;
use app\components\TConsoleController;

class BankController extends TConsoleController
{

    public function actionSync($reset = false)
    {
        self::log( __FUNCTION__. 'Sync Bank');
        self::log("Sync ");
        $banks = Bank::find()->active()->all();
        foreach ( $banks  as $bank)
        try {
            $bank->getBankApi();
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }
}

