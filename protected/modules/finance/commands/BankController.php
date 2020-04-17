<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */

namespace app\modules\finance\commands;

use app\modules\company\models\Bank;
use yii\base\Exception;
use app\components\TConsoleController;

/**
 * BankController implements the commands
 */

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
        $api = new ICICIbankApi();
        try {
            echo $api->balanceCheck($bank->debit_account_no);
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }
}

