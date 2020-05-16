<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\modules\pms\models\Client;

class ClientController extends TConsoleController
{

    public function actionUpdateTotalPaid()
    {
        self::log(__FUNCTION__ . 'Updating Total Paid');

        $query = Client::find()->where([
            'state_id' => Client::STATE_ACTIVE
        ]);

        foreach ($query->each() as $client) {
            $total_paid = $client->total_paid;
            $client->total_paid = $client->getTotalSpendAmount();

            if ($total_paid == $client->total_paid) {
                //skip if nothing changed
                continue;
            }
            self::log($client . ' ==>Total Paid: ' . ($client->total_paid - $total_paid));
            $updateAttributes = [
                'total_paid'
            ];
            /*
             * $invoice = $client->getLastPaymentDate();
             * if ($invoice) {
             * $paidTime = strtotime($invoice->paid_on);
             * $paidTime = strtotime('+1 year', $paidTime);
             * if ($paidTime < time()) {
             * $client->state_id = Client::STATE_DELETED;
             * $updateAttributes[] = 'state_id';
             * }
             * }else {
             *
             * }
             */
            $client->updateAttributes($updateAttributes);
        }
    }
}