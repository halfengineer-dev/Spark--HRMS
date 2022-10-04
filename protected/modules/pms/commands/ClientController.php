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
            $total_time = $client->total_time;
            $client->total_paid = $client->getTotalSpendAmount();
            $client->total_time = $client->getTotalSpendTime();
            if (empty($client->rating_id)) {
                $client->rating_id = Client::RATING_AVERAGE;
                self::log(__FUNCTION__ . 'Updating rating ' . $client);

                $client->updateAttributes([
                    'rating_id'
                ]);
            }

            self::log($client . ' ==>Total Paid: ' . ($client->total_paid - $total_paid));

            if ($total_paid == $client->total_paid) {
                // skip if nothing changed
                continue;
            }

            self::log($client . ' ==>Total time: ' . ($client->total_time - $total_time));
            if ($total_time == $client->total_time) {
                // skip if nothing changed
                continue;
            }

            if ($client->total_time > 0) {
                $rate = round($client->total_paid / $client->total_time);

                if ($rate >= 20) {
                    $client->rating_id = Client::RATING_EXCELLENT;
                } elseif ($rate >= 15) {
                    $client->rating_id = Client::RATING_GOOD;
                } elseif ($rate >= 10) {
                    $client->rating_id = Client::RATING_AVERAGE;
                } elseif ($rate >= 5) {
                    $client->rating_id = Client::RATING_NOT_GOOD;
                } elseif ($rate < 5) {
                    $client->rating_id = Client::RATING_BAD;
                }
                $client->updateAttributes([
                    'rating_id'
                ]);
            }
            $client->updateAttributes([
                'total_paid',
                'total_time'
            ]);
        }
    }
}