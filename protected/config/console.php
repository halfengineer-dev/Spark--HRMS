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
    'bootstrap' => [
        'log'
    ],
    'vendorPath' => VENDOR_PATH,
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset'
    ],
    'timeZone' => date_default_timezone_get(),
    'controllerNamespace' => 'app\commands',
    
    'components' => [
        'urlManager' => [
            'class' => 'app\components\TUrlManager',
            'baseUrl' => (YII_ENV == 'dev') ? 'http://localhost/ji-hrm-web-659/' : 'http://jipanel.com/',
            'enablePrettyUrl' => true,
            'showScriptName' => false
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache'
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => [
                        'error',
                        'warning'
                    ]
                ]
            ]
        ],
        'mailer' => require (MAILER_CONFIG_FILE_PATH)
    
    ],
    'params' => $params
];

if (file_exists(DB_CONFIG_FILE_PATH)) {
    
    $config['components']['db'] = require (DB_CONFIG_FILE_PATH);
}
$config['modules']['backup'] = [
    'class' => 'app\modules\backup\Module'
];

$config['modules']['installer'] = [
    'class' => 'app\modules\installer\Module',
    'sqlfile' => [
        DB_BACKUP_FILE_PATH . '/install.sql'
    
    ],
    'exts' => [
        'imap'
    ]
];
$config['modules']['massemailer'] = [
    'class' => 'app\modules\massemailer\Module',
    'emailImportHelper' => 'app\models\User'
];
$config['modules']['emailreader'] = [
    'class' => 'app\modules\emailreader\Module',
    'ruleActionHelper' => 'app\models\User'

];
$config['modules']['security'] = [
    'class' => 'app\modules\security\Module'
];
$config['modules']['wiki'] = [
    'class' => 'app\modules\wiki\Module'
];
$config['modules']['blog'] = [
    'class' => 'app\modules\blog\Module'
];
$config['modules']['seo'] = [
    'class' => 'app\modules\seo\Module'
];
$config['modules']['sitemap'] = [
    'class' => 'app\modules\sitemap\Module'
];
$config['modules']['support'] = [
    'class' => 'app\modules\support\Module'
];
$config['modules']['social'] = [
    'class' => 'app\modules\social\Module'
];
$config['modules']['notification'] = [
    'class' => 'app\modules\notification\Module'
];
$config['modules']['fileshare'] = [
    'class' => 'app\modules\fileshare\Module'
];
return $config;
