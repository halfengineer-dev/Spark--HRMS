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
use app\components\helpers\TArrayHelper;

/**
 * BankController implements the commands
 */
class BankController extends TConsoleController
{

    public $limit = 1;

    public function options($actionID)
    {
        return TArrayHelper::merge(parent::options($actionID), [
            'limit'
        ]);
    }

    public function optionAliases()
    {
        return TArrayHelper::merge(parent::optionAliases(), [
            'l' => 'limit'
        ]);
    }

    /**
     * Sync all ICICI Bank accounts
     *
     * @param boolean $reset
     */
    public function actionSyncAll($reset = false)
    {
        self::log(__FUNCTION__ . 'Sync All Starts');
        if ($this->force || date('l') == 'Monday') {

            self::log(__FUNCTION__ . 'Sync Bank All');

            $banksQuery = Bank::find()->active();
            $banksQuery->andWhere([
                'like',
                'bank_name',
                'ICICI Bank'
            ]);
            foreach ($banksQuery->each() as $bank) {
                $this->actionSyncBank($bank->id);
            }
        }
        self::log(__FUNCTION__ . 'Sync All Ends');
    }

    /**
     * TEST:Sync Bank account by ID
     *
     * @param integer $id
     * @return number
     */
    public function actionSyncBank($id)
    {
        self::log(__FUNCTION__ . 'Sync Bank' . $id);
        $bank = Bank::findOne($id);

        if ($bank == null) {
            return 0;
        }
        $api = new ICICIbankApi([
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => $bank->getUrn(),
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
     * TEST:Get Bank Statement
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
                'URN' => $bank->getUrn(),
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
     * TEST:Bank Transcation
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
            // 'dryRun' => $this->dryRun,
            'modeUAT' => $this->dryRun ? 1 : 0,
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => $bank->getUrn(),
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
     * TEST: Bank Transcation status check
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
            'modeUAT' => $this->dryRun ? 1 : 0,
            'params' => [
                'CORPID' => $bank->bank_key,
                "USERID" => "SHIVPANJ",
                'URN' => $bank->getUrn()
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
    public function actionProcess($id = null)
    {
        $this->force = true;
        $this->limit = 10;
        $query = Transaction::find();

        $query->where([
            'state_id' => Transaction::STATE_APPROVED
        ]);

        if ($id != null && is_numeric($id)) {
            $query->andWhere([
                'id' => $id
            ]);
        }
        $query->andWhere([
            '<=',
            'due_on',
            date('Y-m-d')
        ])
            ->limit($this->limit)
            ->orderBy('id asc');

        self::log(__FUNCTION__ . ': Processing Transactions: ' . $query->count());

        foreach ($query->each() as $model) {
            self::log('========================================================');
            self::log($model->id . ': processing: ' . $model);

            if ($this->force != true) {

                $installYesnno = \yii\helpers\BaseConsole::input("Continue ? (Y/n) ");
                if ($installYesnno != 'Y') {
                    self::log('Cancelled');
                    self::log('====================== END ==================================');
                    return 0;
                }
            } else {
                // sleep for 1 seconds
                sleep(1);
            }
            $bank = $model->bank;

            if ($bank == null) {
                self::log(__FUNCTION__ . ': Transactions bank account null: ');
                continue;
            }

            $api = new ICICIbankApi([
                // 'modeUAT' => $this->dryRun ? 1 : 0,
                'params' => [
                    'CORPID' => $bank->bank_key,
                    "USERID" => "SHIVPANJ",
                    'URN' => $bank->getUrn(),
                    'DEBITACC' => $bank->debit_account_no
                ]
            ]);
            try {
                $out = $api->transaction([
                    'CREDITACC' => $model->account,
                    'IFSC' => $model->ifsc,
                    'AMOUNT' => $model->amount,
                    'CURRENCY' => 'INR',
                    'PAYEENAME' => $model->title,
                    'REMARKS' => $model->remarks,
                    'UNIQUEID' => $model->getBankUniqueID(),
                    'TXNTYPE' => 'RGS'
                ]);

                var_dump($out);

                if ($api->isHttpOk()) {
                    $model->state_id = Transaction::STATE_PENDING;
                    if ($api->isSuceess()) {
                        if (isset($out['UTRNUMBER'])) {
                            $model->transaction = $out['UTRNUMBER'];
                            $model->state_id = Transaction::STATE_COMPLETED;
                        }
                    }
                    if ($api->isFailure()) {
                        $model->state_id = Transaction::STATE_FAILED;
                    }
                    if ($api->isPending()) {
                        $model->state_id = Transaction::STATE_PENDING;
                    }
                    $model->response = json_encode($out);
                    $model->save();
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    /**
     * Bank check Transcations status
     *
     * @param integer $id
     * @return number
     */
    public function actionUpdateStatus()
    {
        $query = Transaction::find();

        $query->where([
            'state_id' => Transaction::STATE_PENDING
        ])
            ->limit($this->limit)
            ->orderBy('id asc');

        self::log(__FUNCTION__ . ': Pending Transactions Count: ' . $query->count());
        foreach ($query->each() as $model) {

            self::log($model->id . ': Updating Transaction : ' . $model);

            $bank = $model->bank;

            if ($bank == null) {
                self::log(__FUNCTION__ . ': Transactions bank account null: ');
                continue;
            }

            $api = new ICICIbankApi([
                // 'modeUAT' => 1,
                'params' => [
                    'CORPID' => $bank->bank_key,
                    "USERID" => "SHIVPANJ",
                    'URN' => $bank->getUrn()
                ]
            ]);

            try {
                $out = $api->transactionStatus([
                    'UNIQUEID' => $model->getBankUniqueID()
                ]);

                var_dump($out);

                if ($api->isHttpOk()) {
                    if ($api->isSuceess()) {
                        if (isset($out['UTRNUMBER'])) {
                            $model->transaction = $out['UTRNUMBER'];
                            $model->state_id = Transaction::STATE_COMPLETED;
                        }
                    }
                    if ($api->isFailure()) {
                        $model->state_id = Transaction::STATE_FAILED;
                    }
                    if ($api->isPending()) {
                        $model->state_id = Transaction::STATE_PENDING;
                    }
                    $model->response = json_encode($out);
                    $model->save();
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }
}

