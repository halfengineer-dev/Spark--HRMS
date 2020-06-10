<?php
use yii\base\Exception;
use yii\base\ErrorException;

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
    } catch (Exception $ex) {
        dlog('Command Failed:' . $cmd);
        dlog($ex->getMessage());
        dlog($ex->getTraceAsString());
    } catch (ErrorException $ex) {
        dlog('Command Failed:' . $cmd);
        dlog($ex->getMessage());
        dlog($ex->getTraceAsString());
    }
}
$hr = date('H');
$min = date('i');
if ($hr == '09' && $min == '30') {
    cmd($application, 'attendance/record/sync');
    cmd($application, 'attendance/record/time-report');
}
if (($hr == '08' && $min == '30') || ($hr == '20' && $min == '30')) {
    cmd($application, 'git-access/auto-lock');
}
// Gitlab
cmd($application, 'gitlab/event');
cmd($application, 'status/auto-status-attendance');
cmd($application, 'status/user-status');
cmd($application, 'pms/project/update-status');
