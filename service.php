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

function cmd($application, $cmd, $params = [])
{
    try {
        $application->runAction($cmd, $params);
    } catch (\Exception $ex) {
        dlog('Command Failed:' . $cmd);
        dlog($ex->getMessage());
        dlog($ex->getTraceAsString());
    } catch (ErrorException $ex) {
        dlog('Command Failed:' . $cmd);
        dlog($ex->getMessage());
        dlog($ex->getTraceAsString());
    }
}

if (Yii::$app->hasModule('deployer')) {

    cmd($application, '/deployer/project');
    cmd($application, '/deployer/command');
    cmd($application, '/deployer/cron');
    cmd($application, '/deployer/checklist');
}

if (Yii::$app->hasModule('smtp')) {
    cmd($application, '/email-queue/send');
    cmd($application, '/email-queue/clear', [
        '1'
    ]);
}

if (Yii::$app->hasModule('finance')) {

    cmd($application, '/finance/bank/process', [
        'force' => true,
        'limit' => 10
    ]);
    cmd($application, '/finance/bank/update-status');
}

if (Yii::$app->hasModule('emailreader')) {
    cmd($application, '/emailreader/email/sync');
    cmd($application, '/emailreader/email/clean');
}

if (Yii::$app->hasModule('mailer')) {
    cmd($application, '/mailer/campaign/process');
}

if (Yii::$app->hasModule('attendance')) {
    cmd($application, 'attendance/record/clear-events');
}
if (Yii::$app->hasModule('pms')) {
    cmd($application, '/pms/timer/cleanup');
    cmd($application, '/pms/meeting/reminder');
    cmd($application, 'pms/project/archive');
}

cmd($application, 'user/clear-history');

sleep(5);

