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
use app\modules\finance\models\BankSummary;
use app\modules\finance\models\Transaction;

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
                        'params' => [
                            'CORPID' => $bank->bank_key,
                            "USERID" => "SHIVPANJ",
                            'URN' => 'URN' . substr($bank->bank_key, 0, 5),
                            'ACCOUNTNO' => $bank->debit_account_no
                        ]
                    ]);

                    $data = $api->balanceCheck();

                    if ($data) {
                        BankSummary::addSummary($bank, $data);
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
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => 'URN' . substr($bank->bank_key, 0, 5),
                'ACCOUNTNO' => $bank->debit_account_no
            ]
        ]);
        try {
            $data = $api->balanceCheck();
            $statement = $api->statementCheck();
            if ($data) {
                BankSummary::addSummary($bank, $data, $statement);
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
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => 'URN' . substr($bank->bank_key, 0, 5),
                'ACCOUNTNO' => $bank->debit_account_no
            ]
        ]);
        try {
            echo $api->statementCheck([
                'FROMDATE' => date('d-m-Y', strtotime('-7 days')),
                'TODATE' => date('d-m-Y')
            ]);
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }

    /**
     * Bank Transcation
     *
     * @param integer $id
     * @return number
     */
    public function actionTransaction($id)
    {
        self::log(__FUNCTION__ . ' bank ' . $id);

        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }
        $api = new ICICIbankApi([
            'dryRun' => $this->dryRun,
            // 'modeUAT' => 1,
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => 'URN' . substr($bank->bank_key, 0, 5),
                'DEBITACC' => $bank->debit_account_no
            ]
        ]);

        $uniqueID = date('Hi');
        try {
            $out = $api->transaction([
                'CREDITACC' => '003101507685',
                'IFSC' => 'ICIC0000011', // 'ICIC0000031',
                'AMOUNT' => '100',
                'CURRENCY' => 'INR',
                'PAYEENAME' => 'SHIV',
                'REMARKS' => 'Test',
                'UNIQUEID' => $uniqueID,
                'TXNTYPE' => 'TPA'
            ]);

            var_dump($out);
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }

    /**
     * Bank Transcation
     *
     * @param integer $id
     * @return number
     */
    public function actionTransactionStatus($id, $uniqueID)
    {
        self::log(__FUNCTION__ . ' bank ' . $id);

        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }
        $api = new ICICIbankApi([
            // 'modeUAT' => 1,
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => 'URN' . substr($bank->bank_key, 0, 5)
            ]
        ]);

        try {
            $out = $api->transactionStatus([

                'UNIQUEID' => $uniqueID
            ]);

            var_dump($out);
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
        }
    }

    /**
     * Bank Process Transcations
     *
     * @param integer $id
     * @return number
     */
    public function actionProccess($id)
    {
        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }

        self::log(__FUNCTION__ . 'Clear Transactions');
        $query = Transaction::find();

        $query->where([
            'state_id' => Transaction::STATE_NEW
        ])
            ->limit(2)
            ->orderBy('id asc');

        $api = new ICICIbankApi([
            'modeUAT' => 1,
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => 'URN' . substr($bank->bank_key, 0, 5),
                'DEBITACC' => $bank->debit_account_no
            ]
        ]);
        foreach ($query->each() as $model) {

            try {
                $out = $api->transaction([
                    'CREDITACC' => $model->account,
                    'IFSC' => 'ICIC0000011', // $model->ifsc,
                    'AMOUNT' => $model->amount,
                    'CURRENCY' => 'INR',
                    'PAYEENAME' => $model->title,
                    'REMARKS' => $model->title,
                    'UNIQUEID' => $model->id,
                    'TXNTYPE' => 'TPA'
                ]);
                $model->state_id == Transaction::STATE_PENDING;
                $model->save();
                var_dump($out);
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    /**
     * Bank Process Transcations
     *
     * @param integer $id
     * @return number
     */
    public function actionUpdateStatus($id)
    {
        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }

        self::log(__FUNCTION__ . 'Clear Transactions');
        $query = Transaction::find();

        $query->where([
            'state_id' => Transaction::STATE_PENDING
        ])
            ->limit(2)
            ->orderBy('id asc');

        $api = new ICICIbankApi([
            'modeUAT' => 1,
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => 'URN' . substr($bank->bank_key, 0, 5)
            ]
        ]);

        foreach ($query->each() as $model) {
            try {
                $out = $api->transactionStatus([

                    'UNIQUEID' => $model->id
                ]);

                if ($out['RESPONSE'] == 'SUCCESS') {
                    if ($out['STATUS'] == 'SUCCESS') {
                        $model->state_id == Transaction::STATE_COMPLETED;
                        $model->transaction = $out['UTRNUMBER'];

                        $model->save();
                    }
                    if ($out['STATUS'] == 'FAILURE') {
                        $model->state_id == Transaction::STATE_CANCELLED;

                        $model->save();
                    }
                }
                var_dump($out);
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }
}

