<?php
require 'common.php';

$config = require (DB_CONFIG_PATH . '/console.php');

require (VENDOR_PATH . 'autoload.php');
require (VENDOR_PATH . 'yiisoft/yii2/Yii.php');

$application = new yii\console\Application($config);

function dlog($str)
{
    echo $str . PHP_EOL;
}

function cmd($application, $cmd)
{
    try {
        $application->runAction($cmd);
    } catch (\Exception $ex) {
        dlog($ex->getMessage());
        dlog($ex->getTraceAsString());
    }
}

while (1) {
    if (Yii::$app->hasModule('emailreader')) {
        cmd($application, '/emailreader/email/read');
        cmd($application, '/emailreader/email/sync');
        cmd($application, '/emailreader/email/clean');
        cmd($application, '/emailreader/email/send');
        cmd($application, '/massemailer/campaign/process');
    }
    else {
        cmd($application, '/email/send');
    }
    if (Yii::$app->hasModule('massemailer')) {
      
        cmd($application, '/massemailer/campaign/process');
    }
    sleep(30);
}
