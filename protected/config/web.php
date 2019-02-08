<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
$params = require (__DIR__ . '/params.php');

$config = [
    'id' => PROJECT_NAME,
    'name' => PROJECT_NAME,
    'basePath' => dirname(__DIR__),
    'bootstrap' => [
        'log',
        'app\components\TBootstrap'
    ],
    'vendorPath' => VENDOR_PATH,
    'timeZone' => date_default_timezone_get(),
    'components' => [
        
        'request' => [
            'class' => 'app\components\TRequest'
        ],
        
        'settings' => [
            'class' => 'app\components\Settings'
        
        ],
        'session' => [
            'class' => 'app\components\TSession'
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache'
        ],
        'user' => [
            'class' => 'app\components\WebUser'
        
        ],
        
        'mailer' => require (MAILER_CONFIG_FILE_PATH),
        'log' => [
            'traceLevel' => defined('YII_DEBUG') ? 3 : 0,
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
        
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'thousandSeparator' => ',',
            'decimalSeparator' => '.',
            'defaultTimeZone' => date_default_timezone_get(),
            'datetimeFormat' => 'php:Y-m-d h:i:s A',
            'dateFormat' => 'php:Y-m-d'
        ],
        
        'urlManager' => [
            'class' => 'app\components\TUrlManager',
            'rules' => [
                
                [
                    'pattern' => 'aboutus',
                    'route' => 'site/about'
                ],
                [
                    'pattern' => 'contactus',
                    'route' => 'site/contact'
                ],
                [
                    'pattern' => 'faq',
                    'route' => 'support/faq'
                ],
                'image/files/<file>' => 'image/files',
                '<action:thankyou|privacy|features|copyrights|terms|pricing>' => 'site/<action>',
                '<controller:[A-Za-z-]+>/<id:\d+>/<title>' => '<controller>/view',
                '<controller:[A-Za-z-]+>/<id:\d+>' => '<controller>/view',
                '<controller:[A-Za-z-]+>/<action:[A-Za-z-]+>/<id:\d+>/<title>' => '<controller>/<action>',
                '<controller:[A-Za-z-]+>/<action:[A-Za-z-]+>/<id:\d+>' => '<controller>/<action>'
            
            ]
        ],
        
        'view' => [
            'theme' => [
                'class' => 'app\components\AppTheme',
                'name' => 'new'
                                    
            // 'style'=>'green'
            ]
        ]
    ],
    'params' => $params,
    
    'modules' => [
        
        'sitemap' => [
            'class' => 'app\modules\sitemap\Module',
            'models' => [
                // your models
                
                'app\models\Page',
                // 'app\models\Project',
                'app\modules\blog\models\Post'
            ],
            
            'urls' => [
                
                [
                    'loc' => '/',
                    'priority' => '1.0'
                ],
                [
                    'loc' => 'aboutus'
                ],
                [
                    'loc' => 'terms'
                ],
                [
                    'loc' => 'privacy'
                ],
                [
                    'loc' => 'contactus'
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
} else {
    $config['modules']['installer'] = [
        'class' => 'app\modules\installer\Module',
        'sqlfile' => [
            DB_BACKUP_FILE_PATH . '/install.sql'
        
        ]
    ];
}
if (YII_ENV == 'dev') {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = 'yii\debug\Module';
    
    $config['modules']['tugii'] = [
        'class' => 'app\modules\tugii\Module'
    ];
    $config['components']['errorHandler'] = [
        'errorAction' => 'site/error'
    ];
    $config['components']['errorHandler'] = [
        'errorAction' => 'log/custom-error'
    ];
} else {
    
    $config['components']['errorHandler'] = [
        'errorAction' => 'log/custom-error'
    ];
}

$config['modules']['backup'] = [
    'class' => 'app\modules\backup\Module'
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
$config['modules']['support'] = [
    'class' => 'app\modules\support\Module'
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
$config['modules']['social'] = [
    'class' => 'app\modules\social\Module'
];
$config['modules']['shadow'] = [
    'class' => 'app\modules\shadow\Module'
];
$config['modules']['comment'] = [
    'class' => 'app\modules\comment\Module'
];
$config['modules']['quote'] = [
    'class' => 'app\modules\quote\Module'
];
$config['modules']['notification'] = [
    'class' => 'app\modules\notification\Module',
    'isNotify' => false
];
$config['modules']['fileshare'] = [
    'class' => 'app\modules\fileshare\Module'
];
$config['modules']['employee'] = [
    'class' => 'app\modules\employee\Module'
];
$config['modules']['pms'] = [
    'class' => 'app\modules\pms\Module'
];
$config['modules']['skill'] = [
    'class' => 'app\modules\skill\Module'
];
$config['modules']['poll'] = [
    'class' => 'app\modules\poll\Module'
];
$config['modules']['report'] = [
    'class' => 'app\modules\report\Module'
];
return $config;
