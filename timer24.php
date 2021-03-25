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
$dayName = date('l');

if ($dayName == 'Sunday') {
    cmd($application, 'employee/profile/user-confirmation');
    dlog('Non working  hours:');
    exit();
}
// PMS module
cmd($application, 'pms/timer/summary');
cmd($application, 'pms/timer/milestones');
cmd($application, 'pms/client/update-total-paid');
cmd($application, 'pms/meeting/update');
cmd($application, 'pms/project/team');
cmd($application, 'pms/task/assigned-to');

// Employee
cmd($application, 'employee/profile/birthday-post');
cmd($application, 'employee/profile/user-confirmation');
cmd($application, 'announcement/post/check-emails');
cmd($application, 'training/session/reminder');

// Attendance
// cmd($application, 'attendance/record/sync-attendence');
// cmd($application, 'attendance/record/time-report');
cmd($application, 'attendance/record/break-report');
cmd($application, 'attendance/record/verify');
cmd($application, 'attendance/record/cancel-leave');

// Finance
cmd($application, 'finance/currency/sync');
cmd($application, 'finance/bank/sync-all');

if (Yii::$app->hasModule('payroll')) {
    cmd($application, 'payroll/process/summary');
}

// Report
cmd($application, 'report/timer/summary');

// qa
cmd($application, 'qa/request/report');

// review
cmd($application, 'review/timer/pending-reviews');

// Helpdesk
cmd($application, 'helpdesk/timer/expire-tickets');
cmd($application, 'helpdesk/timer/expire-permissions');

// asset
cmd($application, 'device/update');

cmd($application, 'backup/timer');
// clear cache and runtime
cmd($application, 'clear/index');
