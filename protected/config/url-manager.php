<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
return [
    [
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
    ]
];