<?php
   return [
      'class' => 'yii\db\Connection',
      'dsn' => 'mysql:host=' . getenv('MYSQL_HOST'). ';dbname=' .getenv('MYSQL_DATABASE'),
      'emulatePrepare' => true,
      'username' => getenv('MYSQL_USER'),
      'password' => getenv('MYSQL_PASSWORD'),
      'charset' => 'utf8mb4',
      'tablePrefix' => 'tbl_',
      'enableSchemaCache' => 1 ,
      'schemaCacheDuration' => 3600,
      'schemaCache' => 'cache',
  ];
