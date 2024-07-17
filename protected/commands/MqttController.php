<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;

class MqttController extends TConsoleController
{

    public function actionReceive()
    {
        $server = 'mosquitto';
        $port = 1883;
        $clientId = 'test-subscriber1';

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);
        $mqtt->connect();
        $mqtt->subscribe('promis/attendance/event', function ($topic, $message, $retained, $matchedWildcards) {
            echo sprintf("Received message on topic [%s]: %s\n", $topic, $message);
        }, 0);
        $mqtt->loop(true);
        $mqtt->disconnect();
    }

    public function actionSend()
    {
        $server = 'mosquitto';
        $port = 1883;
        $clientId = 'test-publisher2';

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);
        $mqtt->connect();
        $mqtt->publish('promis/attendance/event', 'Hello World!', 0);
        $mqtt->disconnect();
    }
}

