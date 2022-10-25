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
    $params[0] = $cmd;
    $params[1] = '*/30 * * * *';
    try {
        $application->runAction('scheduler/cronjob/add', $params);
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

cmd($application, 'cache/flush-all');

$hr = date('H');
$min = date('i');
if ($hr == '09' || $hr == '10') {
    cmd($application, 'attendance/record/sync');
    cmd($application, 'attendance/record/time-report');
    cmd($application, 'pms/timer/release-plan');
}

$hr = (int) date('G');

$dayName = date('l');

if ($hr > 8 && $hr < 20 && ($dayName != 'Sunday')) {
    dlog(' working  hours:');
    cmd($application, 'pms/report/assignment');
    cmd($application, '/gitlab/event');
}

cmd($application, 'status/auto-status-attendance');
cmd($application, 'status/user-status');
cmd($application, 'status/reject');

if (Yii::$app->hasModule('pms')) {
    cmd($application, 'pms/timer/stop-when-out');
    cmd($application, 'pms/project/update-status');
}

// Helpdesk
cmd($application, 'helpdesk/timer/reminder');
cmd($application, 'deployer/project/env-check');

