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
$params = require (__DIR__ . '/params.php');

$config = [
    'id' => PROJECT_ID,
    'name' => PROJECT_NAME,
    'basePath' => PROTECTED_PATH,
    'runtimePath' => RUNTIME_PATH,
    'bootstrap' => [
        'log',
        'session',
        'app\components\TBootstrap'
    ],
    'vendorPath' => VENDOR_PATH,
    'timeZone' => date_default_timezone_get(),
    'language' => 'en',
    'components' => [

        'request' => [
            'class' => 'app\components\TRequest',
            'trustedHosts' => [
                '192.168.0.0/20',
                '172.0.0.0/8'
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

        'view' => [
            'theme' => [
                'class' => 'app\components\AppTheme',
                'name' => 'new-html'
            ]
        ]
    ],

    'params' => $params,

    'modules' => [
        'api' => [
            'class' => 'app\modules\api\Api'
        ],
        'sitemap' => [
            'class' => 'app\modules\sitemap\Module',
            'models' => [
                'app\modules\feature\models\Feature',
                'app\modules\blog\models\Post'
            ],

            'urls' => [
                [
                    'loc' => '/',
                    'priority' => '1.0'
                ],

                [
                    'loc' => '/site/about'
                ],
                [
                    'loc' => '/site/privacy'
                ],
                [
                    'loc' => '/site/terms'
                ],
                [
                    'loc' => '/site/pricing'
                ],
                [
                    'loc' => '/contact-us'
                ]
            ],
            'enableGzip' => true
        ]
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset'
    ]
];
if (file_exists(DB_CONFIG_FILE_PATH)) {

    $config['components']['db'] = require (DB_CONFIG_FILE_PATH);
}

$config['components']['mqtt'] = require (DB_CONFIG_PATH . 'mqtt.php');

$config['modules']['logger'] = [
    'class' => 'app\modules\logger\Module',
    'sendLogEmailsTo' => 'support@jiwebtech.com'
];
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
            '*'
        ],
        'checkAccessCallback' => function ($app) {
            return Yii::$app->controller && Yii::$app->controller->module->id == 'debug';
        }
    ];
    $config['modules']['tugii'] = [
        'class' => 'app\modules\tugii\Module'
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
    $config['components']['cache'] = require ('memcache.php');
}

if (defined('ENABLE_ERP')) {
    $config['defaultRoute'] = 'dashboard/index';
}
$config['modules']['backup'] = [
    'class' => 'app\modules\backup\Module'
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

$config['modules']['wiki'] = [
    'class' => 'app\modules\wiki\Module'
];
$config['modules']['blog'] = [
    'class' => 'app\modules\blog\Module'
];
$config['modules']['seo'] = [
    'class' => 'app\modules\seo\Module'
];
$config['modules']['shadow'] = [
    'class' => 'app\modules\shadow\Module'
];
$config['modules']['comment'] = [
    'class' => 'app\modules\comment\Module',
    'type' => 'facebook'
];
$config['modules']['hris'] = [
    'class' => 'app\modules\hris\Module'
];
$config['modules']['review'] = [
    'class' => 'app\modules\review\Module'
];
$config['modules']['notification'] = [
    'class' => 'app\modules\notification\Module',
    'isNotify' => false,
    'isnotificationOnApp' => false
];
$config['modules']['employee'] = [
    'class' => 'app\modules\employee\Module',
    'empastConfig' => [
        'host' => 'https://employeepast.com',
        'access_key' => 'GMFRDLUTjUsRfSTNS4lZHCdRetZ-VFjk'
    ]
];
$config['modules']['pms'] = [
    'class' => 'app\modules\pms\Module'
];
$config['modules']['smtp'] = [
    'class' => 'app\modules\smtp\Module'
];
$config['modules']['settings'] = [
    'class' => 'app\modules\settings\Module'
];
$config['modules']['training'] = [
    'class' => 'app\modules\training\Module'
];
$config['modules']['qa'] = [
    'class' => 'app\modules\qa\Module'
];
$config['modules']['skill'] = [
    'class' => 'app\modules\skill\Module'
];
$config['modules']['poll'] = [
    'class' => 'app\modules\poll\Module'
];
$config['modules']['attendance'] = [
    'class' => 'app\modules\attendance\Module'
];
$config['modules']['report'] = [
    'class' => 'app\modules\report\Module'
];
$config['modules']['feature'] = [
    'class' => 'app\modules\feature\Module'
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
$config['modules']['policy'] = [
    'class' => 'app\modules\policy\Module'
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
$config['modules']['workflow'] = [
    'class' => 'app\modules\workflow\Module'
];
$config['modules']['payroll'] = [
    'class' => 'app\modules\payroll\Module',
    'employeeModel' => 'app\modules\employee\models\profile'
];
$config['modules']['contact'] = [
    'class' => 'app\modules\contact\Module',
    'leadManagerUrl' => 'https://lead.toxsl.com/lead/push'
];
$config['modules']['helpdesk'] = [
    'class' => 'app\modules\helpdesk\Module'
];
$config['modules']['favorite'] = [
    'class' => 'app\modules\favorite\Module'
];
$config['modules']['announcement'] = [
    'class' => 'app\modules\announcement\Module'
];
$config['modules']['todo'] = [
    'class' => 'app\modules\todo\Module'
];
$config['modules']['api'] = [
    'class' => 'app\modules\api2\Module'
];
$config['modules']['target'] = [
    'class' => 'app\modules\target\Module'
];
$config['modules']['deployer'] = [
    'class' => 'app\modules\deployer\Module'
];
$config['modules']['meal'] = [
    'class' => 'app\modules\meal\Module'
];
$config['modules']['vaccination'] = [
    'class' => 'app\modules\vaccination\Module'
];
$config['modules']['overtime'] = [
    'class' => 'app\modules\overtime\Module'
];
$config['modules']['paypal'] = [
    'class' => 'app\modules\paypal\Module'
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
$config['modules']['videocall'] = [
    'class' => 'app\modules\videocall\Module'
];
$config['modules']['tails'] = [
    'class' => 'app\modules\tails\Module'
];
$config['modules']['esign'] = [
    'class' => 'app\modules\esign\Module'
];
$config['modules']['mqtt'] = [
    'class' => 'app\modules\mqtt\Module'
];
return $config;