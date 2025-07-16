<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\meal\commands;

use yii\base\Exception;
use app\modules\meal\models\Record;
use app\components\TConsoleController;
use Yii;

/**
 * record controller
 *
 * @author shiv
 *        
 */
class RecordController extends TConsoleController
{

    /**
     * complete pending meal records
     * can run everyday 3pm
     *
     * @param number $m
     */
    public function actionIndex()
    {
        $query = Record::find()->where([
            'state_id' => Record::STATE_ACTIVE
        ]);

        self::log("Cleaning up : " . $query->count());
        $cleanupCache = 0;
        foreach ($query->each() as $record) {
            self::log("record   :" . $record->id . ' - ' . $record);
            try {
                $record->state_id = Record::STATE_COMPLETED;
                $record->save();
                $cleanupCache = 1;
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
        if ($cleanupCache) {
            self::log("Cleaning up cache");
            Yii::$app->cache->flush();
        }
    }
}

