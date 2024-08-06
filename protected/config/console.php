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
        'device' => 'app\modules\asset\commands\DeviceController',
        'email-queue' => 'app\modules\smtp\commands\EmailQueueController'
    ],
    'components' => [
        'urlManager' => [
            'class' => 'app\components\TUrlManager',

            'rules' => [
                [
                    'pattern' => '/',
                    'route' => 'site/index'
                ],
                [
                    'pattern' => 'contact-us',
                    'route' => '/site/contact'
                ],
                '<controller:file>/<action:files>/<file>' => '<controller>/<action>',
                '<controller:[A-Za-z-]+>/<action:[A-Za-z-]+>/<id:\d+>/<title>' => '<controller>/<action>',
                '<module:[A-Za-z-]+>/<controller:[A-Za-z-]+>/<action:[A-Za-z-]+>/<id:\d+>/<title>' => '<module>/<controller>/<action>',
                '<module:[A-Za-z-]+>/<controller:[A-Za-z-]+>/<id:\d+>/<title>' => '<module><controller>/view',
                '<module:[A-Za-z-]+>/<controller:[A-Za-z-]+>/<action:[A-Za-z-]+>/<id:\d+>' => '<module>/<controller>/<action>',
                '<controller:[A-Za-z-]+>/<id:\d+>/<title>' => '<controller>/view',
                '<controller:[A-Za-z-]+>/<id:\d+>' => '<controller>/view',
                '<controller:[A-Za-z-]+>/<action:[A-Za-z-]+>/<id:\d+>' => '<controller>/<action>',
                '<action:about|contact|privacy|guidelines|copyright|notice|faq|terms|pricing>' => 'site/<action>'
            ]
        ],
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
    'params' => $params,
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset'
    ]
];

if (defined('ENABLE_MEM_CACHE')) {
    $config['components']['cache'] = require ('memcache.php');
}

if (file_exists(DB_CONFIG_FILE_PATH)) {

    $config['components']['db'] = require (DB_CONFIG_FILE_PATH);
}

$config['components']['mqtt'] = require (DB_CONFIG_PATH . 'mqtt.php');

$config['modules']['backup'] = [
    'class' => 'app\modules\backup\Module'
];
if (defined('ENABLE_LDAP')) {
    $config['components']['ldap'] = [
        'class' => 'app\modules\ldap\components\Connection'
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
$config['modules']['scheduler'] = [
    'class' => 'app\modules\scheduler\Module'
];
$config['modules']['storage'] = [
    'class' => 'app\modules\storage\Module'
];
$config['modules']['tails'] = [
    'class' => 'app\modules\tails\Module'
];
$config['modules']['esign'] = [
    'class' => 'app\modules\esign\Module'
];
$config['modules']['contact'] = [
    'class' => 'app\modules\contact\Module',
    'leadManagerUrl' => 'https://lead.toxsl.com/lead/push'
];
$config['modules']['mqtt'] = [
    'class' => 'app\modules\mqtt\Module'
];
return $config;
