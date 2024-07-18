<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use Yii;

class MqttController extends TConsoleController
{

    public function actionReceive($id = 1)
    {
        $mqtt = Yii::$app->mqtt;
        $mqtt->receive('promis/attendance/machine' . $id);
    }

    public function actionSend($id = 1, $msg = 'Hello World!')
    {
        $mqtt = Yii::$app->mqtt;
        $mqtt->send('promis/attendance/machine' . $id, $msg);
    }
}

