<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
$params = require (__DIR__ . '/params.php');

$config = [
    'id' => PROJECT_ID,
    'name' => PROJECT_NAME,
    'basePath' => PROTECTED_PATH,
    'runtimePath' => RUNTIME_PATH,
    'bootstrap' => [
        'log',
        'app\components\TBootstrap'
    ],
    'vendorPath' => VENDOR_PATH,
    'timeZone' => date_default_timezone_get(),
    'controllerNamespace' => 'app\commands',
    'controllerMap' => [
        'clear' => 'app\components\commands\ClearController',
        'module' => 'app\components\commands\ModuleController',
        'user' => 'app\components\commands\UserController',
        'email-queue' => 'app\modules\smtp\commands\EmailQueueController'
    ],
    'components' => [

        'cache' => [
            'class' => 'yii\caching\FileCache'
        ],

        'settings' => [
            'class' => 'app\modules\settings\components\Keys'
        ],
        'formatter' => [
            'class' => 'app\components\formatter\TFormatter',
            'thousandSeparator' => ',',
            'decimalSeparator' => '.',
            'defaultTimeZone' => date_default_timezone_get(),
            'datetimeFormat' => 'php:Y-m-d h:i:s A',
            'dateFormat' => 'php:Y-m-d'
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => [
                        'error',
                        'warning',
                        'trace'
                    ]
                ]
            ]
        ],
        'mailer' => [
            'class' => 'app\modules\smtp\components\SmtpMailer'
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
if (defined('ENABLE_MEM_CACHE')) {
    $config['components']['cache'] = require ('memcache.php');
}

if (file_exists(DB_CONFIG_FILE_PATH)) {

    $config['components']['db'] = require (DB_CONFIG_FILE_PATH);
}

$config['components']['mqtt'] = require (DB_CONFIG_PATH . 'mqtt.php');

$config['components']['errorHandler'] = [
    'class' => 'app\modules\logger\components\TErrorHandler'
];

if (defined('ENABLE_LDAP')) {
    $config['components']['ldap'] = [
        'class' => 'app\modules\ldap\components\Connection',
        'useConfigFileOnly' => true
    ];
    $config['modules']['ldap'] = [
        'class' => 'app\modules\ldap\Module'
    ];
}
$config['modules']['mailer'] = [
    'class' => 'app\modules\mailer\Module',
    'models' => [
        'app\models\User',
        'app\modules\pms\models\Client',
        'app\modules\employee\models\Profile',
        'app\modules\finance\models\Vendor'
    ]
];
$config['modules']['employee'] = [
    'class' => 'app\modules\employee\Module',
    'empastConfig' => [
        'host' => 'https://employeepast.com',
        'access_key' => '595BTCez0tm3HRENoi_lI2Z1pOF3qaq9'
    ]
];

$config['modules']['calling'] = [
    'class' => 'app\modules\calling\Module',

    'nameCheckClasses' => [
        'app\modules\employee\models\Profile' => [
            'contact_no',
            'full_name'
        ],
        'app\modules\pms\models\Client' => [
            'phone',
            'name'
        ]
    ]
];
$config['modules'] = array_merge($config['modules'], require 'modules.php');
return $config;
