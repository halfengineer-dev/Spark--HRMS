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

use app\modules\finance\models\Currency;
use yii\base\Exception;
use app\components\TConsoleController;

/**
 * CurrencyController implements the commands
 */

class CurrencyController extends TConsoleController
{

    public function actionSync($reset = false)
    {
        self::log(__FUNCTION__ . 'Sync Currency');
        self::log("Sync ");

        if ($this->force || date('d') == '01') {
            try {
                Currency::sync();
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    public function actionClear($truncate = false)
    {
        self::log(__FUNCTION__ . 'Clear Currency');
        $query = Currency::find();

        foreach ($query->batch() as $models) {
            foreach ($models as $model) {
                self::log('Deleting :' . $model->id);
                $model->delete();
            }
        }
        if ($truncate) {
            Currency::truncate();
        }
        return 0;
    }
}

