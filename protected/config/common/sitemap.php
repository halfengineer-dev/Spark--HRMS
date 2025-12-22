<?php
return [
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
            ],
            [
                'loc' => '/sdm/default/apis'
            ]
        ],
        'enableGzip' => true
    ]
];

