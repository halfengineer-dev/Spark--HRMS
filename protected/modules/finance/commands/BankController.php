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

use yii\base\Exception;
use app\components\TConsoleController;
use app\modules\company\models\Bank;

/**
 * BankController implements the commands
 */
class BankController extends TConsoleController
{

    /**
     * Sync all ICICI Bank accounts
     *
     * @param boolean $reset
     */
    public function actionSyncAll($reset = false)
    {
        if ($this->force || date('l') == 'Monday') {

            self::log(__FUNCTION__ . 'Sync Bank All');

            $banksQuery = Bank::find()->active();
            $banksQuery->andWhere([
                'like',
                'bank_name',
                'ICICI Bank'
            ]);
            foreach ($banksQuery->each() as $bank)
                try {
                    self::log("Sync " . $bank);
                    $api = new ICICIbankApi([
                        'bank' => $bank
                    ]);

                    $data = $api->balanceCheck();

                    if ($data) {
                        $bank->addSummary($data);
                    }
                } catch (Exception $e) {
                    echo $e->getMessage();
                    echo $e->getTraceAsString();
                }
        }
    }

    /**
     * Sync Bank account by ID
     *
     * @param integer $id
     * @return number
     */
    public function actionSyncBank($id)
    {
        self::log(__FUNCTION__ . 'Sync Bank' . $id);
        self::log("Sync ");
        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }
        $api = new ICICIbankApi([
            'bank' => $bank
        ]);
        try {
            $data = $api->balanceCheck();
            if ($data) {
                $bank->addSummary($data);
            }
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }

    /**
     * Get Bank Statement
     *
     * @param integer $id
     * @return number
     */
    public function actionBankStatement($id)
    {
        self::log(__FUNCTION__ . 'BankStatement ' . $id);

        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }
        $api = new ICICIbankApi([
            'bank' => $bank
        ]);
        try {
            // echo $api->balanceCheck();
            echo $api->statementCheck();
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }
}

