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
if (php_sapi_name() != "cli") {
    echo 'Please run this file from command line interface !!!';
    exit();
}

require 'common.php';

$config = require (DB_CONFIG_PATH. '/console.php');

require (VENDOR_PATH . 'autoload.php');
require (VENDOR_PATH . 'yiisoft/yii2/Yii.php');

$application = new yii\console\Application ( $config );

try {
    $application->runAction('logger/log/alert');
} catch ( \Exception $ex ) {
    echo $ex->getMessage();
    echo $ex->getTraceAsString();
}
