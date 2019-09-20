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

cmd($application, 'timer/backup');
cmd($application, 'backup/timer/remove');
cmd($application, 'timer/expire');
cmd($application, 'timer/today');
cmd($application, 'pms/project/update');
cmd($application, 'clear/email-queue');
cmd($application, 'pms/project/update-state');
cmd($application, 'attendance/record/sync-attendence');
cmd($application, 'attendance/record/time-report');
cmd($application, 'attendance/record/break-report');
cmd($application, 'helpdesk/ticket/check-ticket');
cmd($application, 'announcement/post/check-emails');
cmd($application, 'timer/birthday-post');
cmd($application, 'training/session/reminder');
