<?php
$modules = [];

$modules['logger'] = [
    'class' => 'app\modules\logger\Module',
    'sendLogEmailsTo' => 'support@jiwebtech.com'
];

// Add extra if you have to
$modules['backup'] = [
    'class' => 'app\modules\backup\Module'
];
$modules['emailreader'] = [
    'class' => 'app\modules\emailreader\Module',
    'ruleActionHelper' => 'app\modules\pms\models\Client'
];
$modules['security'] = [
    'class' => 'app\modules\security\Module'
];
$modules['wiki'] = [
    'class' => 'app\modules\wiki\Module'
];
$modules['blog'] = [
    'class' => 'app\modules\blog\Module'
];
$modules['seo'] = [
    'class' => 'app\modules\seo\Module'
];
$modules['shadow'] = [
    'class' => 'app\modules\shadow\Module'
];
$modules['comment'] = [
    'class' => 'app\modules\comment\Module',
    'type' => 'facebook'
];
$modules['pms'] = [
    'class' => 'app\modules\pms\Module'
];
$modules['notification'] = [
    'class' => 'app\modules\notification\Module',
    'isNotify' => false,
    'isnotificationOnApp' => false
];
$modules['training'] = [
    'class' => 'app\modules\training\Module'
];
$modules['qa'] = [
    'class' => 'app\modules\qa\Module'
];
$modules['skill'] = [
    'class' => 'app\modules\skill\Module'
];
$modules['poll'] = [
    'class' => 'app\modules\poll\Module'
];
$modules['report'] = [
    'class' => 'app\modules\report\Module'
];
$modules['feature'] = [
    'class' => 'app\modules\feature\Module'
];
$modules['attendance'] = [
    'class' => 'app\modules\attendance\Module'
];
$modules['help'] = [
    'class' => 'app\modules\help\Module'
];
$modules['rbac'] = [
    'class' => 'app\modules\rbac\Module'
];
$modules['company'] = [
    'class' => 'app\modules\company\Module'
];
$modules['gitlab'] = [
    'class' => 'app\modules\gitlab\Module'
];
$modules['policy'] = [
    'class' => 'app\modules\policy\Module'
];
$modules['smtp'] = [
    'class' => 'app\modules\smtp\Module'
];
$modules['settings'] = [
    'class' => 'app\modules\settings\Module'
];
$modules['asset'] = [
    'class' => 'app\modules\asset\Module'
];
$modules['inventory'] = [
    'class' => 'app\modules\inventory\Module'
];
$modules['finance'] = [
    'class' => 'app\modules\finance\Module'
];
$modules['review'] = [
    'class' => 'app\modules\review\Module'
];
$modules['workflow'] = [
    'class' => 'app\modules\workflow\Module'
];
$modules['payroll'] = [
    'class' => 'app\modules\payroll\Module',
    'employeeModel' => 'app\modules\employee\models\profile'
];
$modules['helpdesk'] = [
    'class' => 'app\modules\helpdesk\Module'
];
$modules['favorite'] = [
    'class' => 'app\modules\favorite\Module'
];
$modules['announcement'] = [
    'class' => 'app\modules\announcement\Module'
];
$modules['todo'] = [
    'class' => 'app\modules\todo\Module'
];
$modules['target'] = [
    'class' => 'app\modules\target\Module'
];
$modules['deployer'] = [
    'class' => 'app\modules\deployer\Module'
];
$modules['overtime'] = [
    'class' => 'app\modules\overtime\Module'
];
$modules['ytd'] = [
    'class' => 'app\modules\ytd\Module'
];
$modules['scheduler'] = [
    'class' => 'app\modules\scheduler\Module'
];
$modules['storage'] = [
    'class' => 'app\modules\storage\Module'
];
$modules['tails'] = [
    'class' => 'app\modules\tails\Module'
];
$modules['esign'] = [
    'class' => 'app\modules\esign\Module'
];
$modules['vaccination'] = [
    'class' => 'app\modules\vaccination\Module'
];
$modules['videocall'] = [
    'class' => 'app\modules\videocall\Module'
];
$modules['contact'] = [
    'class' => 'app\modules\contact\Module',
    'leadManagerUrl' => 'https://lead.toxsl.com/lead/push'
];
$modules['notification'] = [
    'class' => 'app\modules\notification\Module',
    'isNotify' => false,
    'isnotificationOnApp' => false
];
$modules['mqtt'] = [
    'class' => 'app\modules\mqtt\Module'
];
$modules['payment'] = [
    'class' => 'app\modules\payment\Module'
];
$modules['meal'] = [
    'class' => 'app\modules\meal\Module'
];
$modules['sdm'] = [
    'class' => 'app\modules\sdm\Module'
];
$modules['chat'] = [
    'class' => 'app\modules\chat\Module'
];
$modules['api'] = [
    'class' => 'app\modules\api\Module'
];
$modules['sitemap'] = [
    'class' => 'app\modules\sitemap\Module'
];
$modules['travel'] = [
    'class' => 'app\modules\travel\Module'
];
$modules['calling'] = [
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
$modules['mailer'] = [
    'class' => 'app\modules\mailer\Module',
    'models' => [
        'app\models\User',
        'app\modules\pms\models\Client',
        'app\modules\employee\models\Profile',
        'app\modules\finance\models\Vendor'
    ]
];
$modules['employee'] = [
    'class' => 'app\modules\employee\Module',
    'empastConfig' => [
        'host' => 'https://employeepast.com',
        'access_key' => 'GMFRDLUTjUsRfSTNS4lZHCdRetZ-VFjk'
    ]
];
$modules['electricity'] = [
    'class' => 'app\modules\electricity\Module'
];
foreach (glob(__DIR__ . "/common/*.php") as $file) {

    $modules = array_merge($modules, require $file);
}

return $modules;
