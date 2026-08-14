<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
$params = require(__DIR__ . '/params.php');

$config = [
    'id' => PROJECT_ID,
    'name' => PROJECT_NAME,
    'basePath' => PROTECTED_PATH,
    'runtimePath' => RUNTIME_PATH,
    'bootstrap' => [
        'session',
        'log',
        'app\components\TBootstrap'
    ],
    'vendorPath' => VENDOR_PATH,
    'timeZone' => date_default_timezone_get(),
    'language' => 'en',
    'components' => [

        'xsHelperUser' => [
            'class' => 'app\components\XsHelperUser',
            'server_endpoint' => 'https://xs.jisecure.com/',
            'server_key' => 'y5GB7bKNQ1X42BNgo7QmSWlw3QYwwv1D',
            'server_company_id' => 1
        ],

        'request' => [
            'class' => 'app\components\TRequest',
            'trustedHosts' => [
                '192.168.0.0/20'
            ]
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache'
        ],

        'settings' => [
            'class' => 'app\modules\settings\components\Keys'
        ],
        'session' => [
            'class' => 'app\components\TSession'
        ],
        'user' => [
            'class' => 'app\components\WebUser'
        ],

        'mailer' => [
            'class' => 'app\modules\smtp\components\SmtpMailer'
        ],
        'log' => [
            'traceLevel' => defined('YII_DEBUG') ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => [
                        'error',
                        'warning',
                        'info',
                        'trace'
                    ]
                ]
            ]
        ],

        'formatter' => [
            'class' => 'app\components\formatter\TFormatter',
            'thousandSeparator' => ',',
            'decimalSeparator' => '.',
            'defaultTimeZone' => date_default_timezone_get(),
            'datetimeFormat' => 'php:Y-m-d h:i:s A',
            'dateFormat' => 'php:Y-m-d'
        ],
        'authManager' => [
            'class' => 'app\modules\rbac\components\AuthManager',
            'groupModel' => 'app\models\Department',
            'roleModel' => 'app\models\UserRole',
            'userModel' => 'app\models\User'
        ],

        'view' => [
            'theme' => [
                'class' => 'app\components\AppTheme',
                'name' => 'new-html'
            ]
        ]
    ],
    'modules' => [],
    'params' => $params,

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset'
    ]
];
$config['components']['urlManager'] = require 'url-manager.php';
if (file_exists(DB_CONFIG_FILE_PATH)) {

    $config['components']['db'] = require(DB_CONFIG_FILE_PATH);
}

$config['components']['mqtt'] = require(DB_CONFIG_PATH . 'mqtt.php');


$config['components']['errorHandler'] = [
    'class' => 'app\modules\logger\components\TErrorHandler'
];

if (YII_ENV == 'dev') {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'historySize' => 500,
        'allowedIPs' => [
            '127.0.0.1',
            '::1',
            '192.168.10.*',
            '172.*'
        ],
        'checkAccessCallback' => function ($app) {
            return Yii::$app->controller && Yii::$app->controller->module->id == 'debug';
        }
    ];
    $config['modules']['tugii'] = [
        'class' => 'app\modules\tugii\Module',
        'allowedIPs' => [
            '127.0.0.1',
            '::1',
            '192.168.10.*',
            '*'
        ]
    ];
    $config['components']['errorHandler'] = [
        'errorAction' => 'site/error'
    ];
}
if (defined('ENABLE_LDAP')) {
    $config['components']['ldap'] = [
        'class' => 'app\modules\ldap\components\Connection',
        'useConfigFileOnly' => true
    ];
    $config['modules']['ldap'] = [
        'class' => 'app\modules\ldap\Module'
    ];
}
if (defined('ENABLE_MEM_CACHE')) {
    $config['components']['cache'] = require('memcache.php');
}

if (defined('ENABLE_ERP')) {
    $config['defaultRoute'] = 'dashboard/index';
}

$config['modules'] = array_merge($config['modules'], require 'modules.php');

return $config;
