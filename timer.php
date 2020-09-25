<?php

function dlog($str)
{
    echo $str . PHP_EOL;
}

$lock_file = __FILE__ . '.lock';
$fp = fopen($lock_file, 'w+');
if (flock($fp, LOCK_EX | LOCK_NB)) {

    require 'common.php';

    $config = require (DB_CONFIG_PATH . '/console.php');

    require (VENDOR_PATH . 'autoload.php');
    require (VENDOR_PATH . 'yiisoft/yii2/Yii.php');

    $application = new yii\console\Application($config);

    function cmd($application, $cmd)
    {
        try {
            $application->runAction($cmd);
        } catch (\Exception $ex) {
            dlog($ex->getMessage());
            dlog($ex->getTraceAsString());
        }
    }
    try {
		cmd($application, '/emailreader/email/read');
		cmd($application, '/emailreader/email/sync');
		cmd($application, '/emailreader/email/clean');
		cmd($application, '/emailreader/email/send');
		cmd($application, '/massemailer/campaign/process');
    } finally{
        flock($fp, LOCK_UN);
    }
} else {
    dlog("lock Pending");
}
fclose($fp);

$fp = fopen(__DIR__ . '/timer.lock', 'w+');
if (! flock($fp, LOCK_EX | LOCK_NB)) {
    die("Timer lock pending");
}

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
        dlog($cmd);
        $application->runAction($cmd);
    } catch (\Exception $ex) {
        dlog($ex->getMessage());
        dlog($ex->getTraceAsString());
    }
}

cmd($application, '/emailreader/email/read');
cmd($application, '/emailreader/email/sync');
cmd($application, '/emailreader/email/clean');
cmd($application, '/emailreader/email/send');
cmd($application, '/massemailer/campaign/process');

flock($fp, LOCK_UN);

fclose($fp);
