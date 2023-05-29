<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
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
    $params[1] = '0 6 * * *';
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

// Attendance

cmd($application, 'attendance/record/sync');
cmd($application, 'attendance/record/sync-week');
cmd($application, 'attendance/record/time-report');
cmd($application, 'attendance/record/break-report');
cmd($application, 'attendance/record/verify');
cmd($application, 'attendance/record/cancel-leave');

// Employee
cmd($application, 'employee/profile/birthday-post');
cmd($application, 'employee/profile/user-confirmation');
cmd($application, 'employee/profile/auto-ban');
cmd($application, 'employee/profile/work-anniversary');
cmd($application, 'employee/package/auto-accept');
// overtime
cmd($application, 'overtime/employee/auto');

// Finance
if (Yii::$app->hasModule('finance')) {
    cmd($application, 'finance/currency/sync');
    cmd($application, 'finance/bank/sync-all');
    cmd($application, 'finance/income/update');
}

if (\Yii::$app->hasModule('payroll')) {
    cmd($application, 'payroll/process/summary');
}

// PMS module
if (Yii::$app->hasModule('pms')) {

    cmd($application, 'pms/client/update-total-paid');
    cmd($application, 'pms/meeting/update');
    cmd($application, 'pms/project/team');
    cmd($application, 'pms/task/assigned-to');
    cmd($application, 'pms/task/milestone-time');
    cmd($application, 'pms/timer/release-report');
    cmd($application, 'pms/timer/summary');
    cmd($application, 'pms/timer/milestones');
    cmd($application, 'pms/timer/add-target-records');
}
// Report
cmd($application, 'report/timer/summary');

// qa
cmd($application, 'qa/request/report');

// review
cmd($application, 'review/rating/approve');
cmd($application, 'review/timer/pending-reviews');

// Helpdesk
cmd($application, 'helpdesk/timer/expire-tickets');
cmd($application, 'helpdesk/timer/expire-permissions');

// asset
cmd($application, 'asset/device/update');

cmd($application, 'announcement/post/check-emails');
cmd($application, 'training/session/reminder');

cmd($application, 'backup/timer');

if (Yii::$app->hasModule('deployer')) {
    cmd($application, '/deployer/project/env-check');
}

// clear cache and runtime
cmd($application, 'clear/runtime');

cmd($application, 'clear/history');
