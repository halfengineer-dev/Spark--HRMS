<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
if (php_sapi_name() != "cli") {
    echo 'Please run this file from command line interface !!!';
    exit();
}

$params = require (__DIR__ . '/params.php');

$config = [
    'id' => PROJECT_ID,
    'name' => PROJECT_NAME,
    'basePath' => PROTECTED_PATH,
    'runtimePath' => RUNTIME_PATH,
    'bootstrap' => [
        'log'
    ],
    'vendorPath' => VENDOR_PATH,
    'timeZone' => date_default_timezone_get(),
    'controllerNamespace' => 'app\commands',
    'controllerMap' => [
        'clear' => 'app\components\commands\ClearController',
        'module' => 'app\components\commands\ModuleController',
        'user' => 'app\components\commands\UserController',
        'device' => 'app\modules\asset\commands\DeviceController',
        'email-queue' => 'app\modules\smtp\commands\EmailQueueController'
    ],
    'components' => [
        'urlManager' => [
            'class' => 'app\components\TUrlManager',
            'baseUrl' => (YII_ENV == 'dev') ? 'http://localhost/promis-one-1066/' : 'http://192.168.10.33/'
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache'
        ],
        // 'cache' => [
        // 'class' => 'yii\caching\MemCache',
        // 'servers' => [
        // [
        // 'host' => '127.0.0.1',
        // 'port' => 11211,
        // 'weight' => 100
        // ]
        // ],
        // 'useMemcached' => true
        // ],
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
    'params' => $params,
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset'
    ]
];

if (defined('ENABLE_MEM_CACHE')) {

    $config['components']['cache'] = [

        'class' => 'yii\caching\MemCache',
        'servers' => [
            [
                'host' => '127.0.0.1',
                'port' => 11211
            ]
        ]
    ];
}

if (file_exists(DB_CONFIG_FILE_PATH)) {

    $config['components']['db'] = require (DB_CONFIG_FILE_PATH);
}

$config['modules']['backup'] = [
    'class' => 'app\modules\backup\Module'
];
if (defined('ENABLE_LDAP')) {
    $config['components']['ldap'] = @include ('ldap.php');
}
$config['modules']['installer'] = [
    'class' => 'app\modules\installer\Module',
    'sqlfile' => [
        DB_BACKUP_FILE_PATH . '/install.sql'
    ]
];
$config['modules']['mailer'] = [
    'class' => 'app\modules\mailer\Module',
    'models' => [
        'app\models\User',
        'app\modules\pms\models\Client',
        'app\modules\employee\models\Profile',
        'app\modules\finance\models\Vendor'
    ]
];
$config['modules']['emailreader'] = [
    'class' => 'app\modules\emailreader\Module',
    'ruleActionHelper' => 'app\modules\pms\models\Client'
];
$config['modules']['security'] = [
    'class' => 'app\modules\security\Module'
];
$config['modules']['employee'] = [
    'class' => 'app\modules\employee\Module',
    'empastConfig' => [
        'host' => 'https://employeepast.com',
        'access_key' => '595BTCez0tm3HRENoi_lI2Z1pOF3qaq9'
    ]
];
$config['modules']['pms'] = [
    'class' => 'app\modules\pms\Module'
];
$config['modules']['training'] = [
    'class' => 'app\modules\training\Module'
];
$config['modules']['qa'] = [
    'class' => 'app\modules\qa\Module'
];
$config['modules']['report'] = [
    'class' => 'app\modules\report\Module'
];
$config['modules']['attendance'] = [
    'class' => 'app\modules\attendance\Module'
];
$config['modules']['help'] = [
    'class' => 'app\modules\help\Module'
];
$config['modules']['rbac'] = [
    'class' => 'app\modules\rbac\Module'
];
$config['modules']['company'] = [
    'class' => 'app\modules\company\Module'
];

$config['modules']['gitlab'] = [
    'class' => 'app\modules\gitlab\Module'
];
$config['modules']['smtp'] = [
    'class' => 'app\modules\smtp\Module'
];
$config['modules']['settings'] = [
    'class' => 'app\modules\settings\Module'
];
$config['modules']['asset'] = [
    'class' => 'app\modules\asset\Module'
];
$config['modules']['inventory'] = [
    'class' => 'app\modules\inventory\Module'
];
$config['modules']['finance'] = [
    'class' => 'app\modules\finance\Module'
];
$config['modules']['review'] = [
    'class' => 'app\modules\review\Module'
];
$config['modules']['workflow'] = [
    'class' => 'app\modules\workflow\Module'
];
$config['modules']['payroll'] = [
    'class' => 'app\modules\payroll\Module',
    'employeeModel' => 'app\modules\employee\models\profile'
];
$config['modules']['helpdesk'] = [
    'class' => 'app\modules\helpdesk\Module'
];
$config['modules']['announcement'] = [
    'class' => 'app\modules\announcement\Module'
];
$config['modules']['todo'] = [
    'class' => 'app\modules\todo\Module'
];
$config['modules']['target'] = [
    'class' => 'app\modules\target\Module'
];
$config['modules']['deployer'] = [
    'class' => 'app\modules\deployer\Module'
];
$config['modules']['overtime'] = [
    'class' => 'app\modules\overtime\Module'
];
$config['modules']['ytd'] = [
    'class' => 'app\modules\ytd\Module'
];
$config['modules']['calling'] = [
    'class' => 'app\modules\calling\Module'
];
$config['modules']['scheduler'] = [
    'class' => 'app\modules\scheduler\Module'
];
$config['modules']['storage'] = [
    'class' => 'app\modules\storage\Module'
];
return $config;
