# rbac

Role BAsed Access Control

Please add this in your /protected/config/web.php

Inside your modules ->

    'modules' => [

        'rbac' => [
            'class' => 'app\modules\rbac\Module',
            'as access' => [
                'class' => app\modules\rbac\filters\AccessControl::class
            ]
        ]
    ],

Inside your components ->

 'components' => [

 'authManager' => [
 
            'class' => 'app\modules\rbac\components\Auth',
            
        ] 
   ],

Inside your config ->

$config = [

 'as access' => [
 
        'class' => app\modules\rbac\filters\AccessControl::class,
        
        'allowActions' => [
            'site/*',
            'user/signup',
            'user/login',
            'user/recover'
        ]
    ]
];

Then add your tables in database that you will find in rbac/db/install.sql