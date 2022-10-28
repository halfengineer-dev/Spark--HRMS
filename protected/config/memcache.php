<?php
return [
    'class' => 'yii\caching\MemCache',
    'useMemcached' =>true,
    'servers' => [
        [
            'host' => 'memcached',
            'port' => 11211
        ]
    ]
];