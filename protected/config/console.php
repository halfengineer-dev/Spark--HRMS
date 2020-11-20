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
    'basePath' => dirname(__DIR__),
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
        'user' => 'app\components\commands\UserController'
    ],
    'components' => [
        'urlManager' => [
            'class' => 'app\components\TUrlManager',
            'baseUrl' => (YII_ENV == 'dev') ? 'http://localhost/promis-one-1066/' : 'http://192.168.10.33/'
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
            'defaultDuration' => (YII_ENV == 'dev') ? 1 : 60
        ],
        'settings' => [
            'class' => 'app\components\Settings'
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
        'mailer' => require (MAILER_CONFIG_FILE_PATH)
    ],
    'params' => $params,
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset'
    ]
];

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
$config['modules']['massemailer'] = [
    'class' => 'app\modules\massemailer\Module',
    'emailImportHelper' => [
        'app\models\User',
        'app\modules\pms\models\Client'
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
        'host' => YII_DEBUG ? 'http://localhost/employee-past-web-770' : 'http://employeepast.com',
        'access_key' => 'Bel6dhJqtEu2bKAAFVCe3x_zr8Nv6th6'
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
return $config;
