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

            if (empty($client->rating_id)) {
                $client->rating_id = Client::RATING_AVERAGE;
                self::log(__FUNCTION__ . 'Updating rating ' . $client);

                $client->updateAttributes([
                    'rating_id'
                ]);
            }
            if ($total_paid == $client->total_paid) {
                // skip if nothing changed
                continue;
            }
            self::log($client . ' ==>Total Paid: ' . ($client->total_paid - $total_paid));

            if ($client->total_paid > 100000) {

                $client->rating_id = $client->total_paid > 500000 ? Client::RATING_EXCELLENT : Client::RATING_GOOD;
                $client->updateAttributes([
                    'rating_id'
                ]);
            }
            $client->updateAttributes([
                'total_paid'
            ]);
        }
    }
}