<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;

class MqttController extends TConsoleController
{

    public function actionReceive($id = 1)
    {
        $server = 'mosquitto';
        $port = 1883;
        $clientId = 'test-subscriber1';

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);
        $mqtt->connect();
        $mqtt->subscribe('promis/attendance/machine'. $id, function ($topic, $message, $retained, $matchedWildcards) {
            echo sprintf("Received message on topic [%s]: %s\n", $topic, $message);
        }, 0);
        $mqtt->loop(true);
        $mqtt->disconnect();
    }

    public function actionSend($id = 1, $msg = 'Hello World!')
    {
        $server = 'mosquitto';
        $port = 1883;
        $clientId = 'test-publisher2';

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);
        $mqtt->connect();
        $mqtt->publish('promis/attendance/machine' . $id, $msg, 0);
        $mqtt->disconnect();
    }
}

