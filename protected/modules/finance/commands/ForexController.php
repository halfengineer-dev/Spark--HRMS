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

use app\components\TConsoleController;
use app\modules\finance\models\Forex;

/**
 * ForexController implements the commands
 */
class ForexController extends TConsoleController
{

    /**
     * This runs every hour via Cron Job:
     * php yii finance/forex/reminder
     */
    public function actionReminder()
    {
        $activeDeals = Forex::find()->where([
            'state_id' => Forex::STATE_ACTIVE
        ])->all();

        if (! empty($activeDeals)) {
            Forex::sendReminderEmail($activeDeals);
            echo "Hourly summary sent to Email Queue.\n";
        }
    }
}

